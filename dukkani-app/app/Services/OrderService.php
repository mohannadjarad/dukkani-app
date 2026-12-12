<?php

namespace App\Services;

use App\Enums\OrderStatus;
use App\Enums\PaymentMethod;
use App\Models\Customer;
use App\Models\MessageLog;
use App\Models\Order;
use App\Models\Product;
use App\Models\Store;
use App\Models\StoreNotification;
use App\Models\User;
use App\Support\Country;
use App\Support\Phone;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class OrderService
{
    public function __construct(
        protected CartService $cart,
        protected WhatsAppService $whatsapp,
    ) {}

    public function place(Store $store, array $data): Order
    {
        $items = $this->cart->items($store);

        if ($items->isEmpty()) {
            throw ValidationException::withMessages(['cart' => 'سلة الطلب فارغة. أضف منتجاً أولاً.']);
        }

        $fulfillment = $data['fulfillment_type'] ?? 'delivery';
        $payment = $data['payment_method'] ?? 'cash';
        $subtotal = (int) $items->sum('line_total_fils');
        $deliveryFee = $this->cart->deliveryFee($store, $fulfillment);
        $total = $subtotal + $deliveryFee;

        return DB::transaction(function () use ($store, $data, $items, $fulfillment, $payment, $subtotal, $deliveryFee, $total) {
            // Lock the rows before creating the order so two customers cannot
            // buy the last piece at the same time. Untracked products (food)
            // skip this entirely.
            foreach ($items as $item) {
                $product = Product::whereKey($item['product']->id)->lockForUpdate()->first();

                if (! $product || ! $product->is_active) {
                    throw ValidationException::withMessages([
                        'cart' => 'أحد المنتجات في السلة لم يعد متوفراً. حدّثي السلة والمحاولة مرة أخرى.',
                    ]);
                }

                if (! $product->tracksStock()) {
                    continue;
                }

                if ((int) $product->stock_quantity < (int) $item['quantity']) {
                    throw ValidationException::withMessages([
                        'cart' => 'الكمية المطلوبة من «'.$product->name.'» لم تعد متوفرة. المتاح الآن: '.max(0, (int) $product->stock_quantity).'.',
                    ]);
                }

                $product->decrement('stock_quantity', (int) $item['quantity']);
            }

            $country = $data['phone_country'] ?? null;
            $phone = Phone::internationalize(
                $data['phone'],
                Country::isSupported($country) ? (string) $country : $store->dialCode(),
            ) ?? $data['phone'];

            $customer = Customer::firstOrCreate(
                ['store_id' => $store->id, 'phone' => $phone],
                ['name' => $data['name']]
            );

            $customer->name = $data['name'];

            if ($fulfillment === 'delivery' && ! empty($data['delivery_address'])) {
                $customer->address = $data['delivery_address'];
            }

            $customer->save();

            $scheduledAt = $store->isInstant()
                ? now()
                : Carbon::parse($data['scheduled_date'].' '.$data['scheduled_time']);

            $order = Order::create([
                'store_id' => $store->id,
                'customer_id' => $customer->id,
                'number' => $this->nextNumber($store),
                'status' => OrderStatus::New,
                'fulfillment_type' => $fulfillment,
                'scheduled_at' => $scheduledAt,
                'delivery_address' => $fulfillment === 'delivery' ? ($data['delivery_address'] ?? null) : null,
                'subtotal_fils' => $subtotal,
                'delivery_fee_fils' => $deliveryFee,
                'discount_fils' => 0,
                'total_fils' => $total,
                'payment_method' => PaymentMethod::from($payment),
                'balance_due_fils' => $total,
                'customer_notes' => $data['customer_notes'] ?? null,
                'source' => 'storefront',
                'reference_image_path' => $data['reference_image_path'] ?? null,
                'consent_at' => now(),
            ]);

            foreach ($items as $item) {
                $order->items()->create([
                    'product_id' => $item['product']->id,
                    'product_name' => $item['product']->name,
                    'quantity' => $item['quantity'],
                    'unit_price_fils' => $item['unit_price_fils'],
                    'options' => collect($item['options'])->map(fn ($o) => [
                        'name' => $o['name'],
                        'value' => $o['value'],
                        'delta' => $o['delta'],
                    ])->all(),
                    'notes' => $item['notes'],
                    'line_total_fils' => $item['line_total_fils'],
                ]);
            }

            $order->events()->create([
                'type' => 'created',
                'payload' => ['total' => $total, 'items' => $items->sum('quantity')],
            ]);

            StoreNotification::create([
                'store_id' => $store->id,
                'user_id' => $store->owner_id,
                'type' => 'order_created',
                'title' => 'طلب جديد '.$order->number,
                'body' => $order->customer->name.' • '.$order->totalFormatted(),
                'data' => ['order_id' => $order->id],
            ]);

            $this->cart->clear($store);

            // Push after commit so a rolled-back order never reaches the owner's
            // phone. Queues are not running on the free plan, so send inline.
            DB::afterCommit(fn () => app(WebPushService::class)->notifyNewOrder($order));

            return $order;
        });
    }

    public function transition(Order $order, OrderStatus $to, ?User $user = null): Order
    {
        $from = $order->status;

        if (! in_array($to, $from->nextStatuses(), true)) {
            throw ValidationException::withMessages(['status' => 'لا يمكن الانتقال إلى هذه الحالة من الحالة الحالية.']);
        }

        return DB::transaction(function () use ($order, $from, $to, $user) {
            // A cancelled order returns its pieces to the shelf. The status
            // transition can only happen once, so stock is never restored twice.
            if ($to === OrderStatus::Cancelled && $from !== OrderStatus::Cancelled) {
                $order->loadMissing('items');

                foreach ($order->items as $item) {
                    if (! $item->product_id) {
                        continue;
                    }

                    $product = Product::withTrashed()
                        ->whereKey($item->product_id)
                        ->lockForUpdate()
                        ->first();

                    if ($product?->tracksStock()) {
                        $product->increment('stock_quantity', (int) $item->quantity);
                    }
                }
            }

            $order->forceFill(['status' => $to])->save();

            $order->events()->create([
                'user_id' => $user?->id,
                'type' => 'status_changed',
                'payload' => ['from' => $from->label(), 'to' => $to->label(), 'from_value' => $from->value, 'to_value' => $to->value],
            ]);

            if (in_array($to, [OrderStatus::Confirmed, OrderStatus::Delivered], true)) {
                StoreNotification::create([
                    'store_id' => $order->store_id,
                    'user_id' => $order->store->owner_id,
                    'type' => $to === OrderStatus::Delivered ? 'order_delivered' : 'order_confirmed',
                    'title' => 'الطلب '.$order->number.' '.$to->label(),
                    'body' => $order->customer->name.' • '.$order->totalFormatted(),
                    'data' => ['order_id' => $order->id],
                ]);
            }

            return $order->refresh();
        });
    }

    public function addNote(Order $order, ?string $note, ?User $user = null): void
    {
        $order->forceFill(['internal_notes' => $note])->save();

        $order->events()->create([
            'user_id' => $user?->id,
            'type' => 'note_added',
            'payload' => ['note' => $note],
        ]);
    }

    public function logMessage(Order $order, string $template, ?User $user = null): MessageLog
    {
        $log = MessageLog::create([
            'store_id' => $order->store_id,
            'order_id' => $order->id,
            'channel' => 'whatsapp',
            'template' => $template,
            'to' => $order->customer->phone,
            'status' => 'opened',
            'body' => $this->whatsapp->message($order, $template),
            'sent_at' => now(),
        ]);

        $order->events()->create([
            'user_id' => $user?->id,
            'type' => 'whatsapp_sent',
            'payload' => ['template' => $template],
        ]);

        return $log;
    }

    protected function nextNumber(Store $store): string
    {
        $prefix = $this->orderPrefix($store).'-'.now()->format('ymd').'-';
        $count = Order::forStore($store)->where('number', 'like', $prefix.'%')->count() + 1;

        do {
            $number = $prefix.str_pad((string) $count, 3, '0', STR_PAD_LEFT);
            $count++;
        } while (Order::forStore($store)->where('number', $number)->exists());

        return $number;
    }

    /**
     * Each store gets its own order prefix so a number never carries another
     * store's initials. An explicit `order_prefix` wins; otherwise the prefix
     * is built from the Latin initials of the store name, then the slug.
     */
    protected function orderPrefix(Store $store): string
    {
        $custom = strtoupper((string) preg_replace('/[^A-Za-z0-9]/', '', (string) $store->order_prefix));

        if ($custom !== '') {
            return mb_substr($custom, 0, 4);
        }

        $initials = '';

        foreach (preg_split('/[\s\-_]+/', trim((string) $store->name)) ?: [] as $word) {
            if (preg_match('/^[A-Za-z]/', $word) === 1) {
                $initials .= strtoupper($word[0]);
            }
        }

        if ($initials === '') {
            foreach (preg_split('/[\s\-_]+/', trim((string) $store->slug)) ?: [] as $word) {
                if (preg_match('/^[A-Za-z0-9]/', $word) === 1) {
                    $initials .= strtoupper($word[0]);
                }
            }
        }

        return $initials !== '' ? mb_substr($initials, 0, 4) : 'DK';
    }
}
