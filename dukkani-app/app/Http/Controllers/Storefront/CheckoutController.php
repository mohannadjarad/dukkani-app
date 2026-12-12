<?php

namespace App\Http\Controllers\Storefront;

use App\Models\Store;
use App\Services\OrderService;
use App\Services\PlanService;
use App\Services\ScheduleService;
use App\Support\Country;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class CheckoutController extends StorefrontController
{
    public function create(Store $store, ScheduleService $schedule, PlanService $plans): View|RedirectResponse
    {
        if (! $plans->canAcceptOrder($store)) {
            return redirect()->route('storefront.checkout.limit', $store);
        }

        $items = $this->cart->items($store);

        if ($items->isEmpty()) {
            return redirect()
                ->route('storefront.menu', $store)
                ->with('status', 'السلة فارغة. يمكن الاختيار من '.$store->catalogLabel().' أولاً.');
        }

        if ($this->cart->hasStockIssues($store)) {
            return redirect()
                ->route('storefront.cart', $store)
                ->withErrors(['cart' => 'بعض الكميات في السلة لم تعد متوفرة. عدّلي الكمية للمتابعة.']);
        }

        $store->load('hours');
        [$defaultDate, $defaultTime] = $schedule->defaults($store);

        $subtotal = (int) $items->sum('line_total_fils');
        $fulfillment = old('fulfillment_type', $store->delivery_enabled ? 'delivery' : 'pickup');

        $payload = $schedule->payload($store);
        $checkoutConfig = array_merge($payload, [
            'instant' => $store->isInstant(),
            'orderMode' => $store->orderMode()->value,
            'fulfillment' => $fulfillment,
            'payment' => old('payment_method', 'cash'),
            'date' => old('scheduled_date', $defaultDate),
            'time' => old('scheduled_time', $defaultTime),
            'subtotal' => $subtotal,
            'deliveryFee' => $store->delivery_enabled ? (int) $store->delivery_fee_fils : 0,
            'deliveryEnabled' => (bool) $store->delivery_enabled,
            'pickupEnabled' => (bool) $store->pickup_enabled,
            'name' => old('name'),
            'phone' => old('phone'),
            'phoneCountry' => old('phone_country', $store->dialCode()),
            'phoneExamples' => Country::examples(),
            'address' => old('delivery_address'),
            'notes' => old('customer_notes'),
        ]);

        return $this->render($store, 'storefront.checkout', [
            'items' => $items,
            'subtotal' => $subtotal,
            'defaultDate' => $defaultDate,
            'defaultTime' => $defaultTime,
            'schedule' => $payload,
            'checkoutConfig' => $checkoutConfig,
            'countries' => Country::options($store->dialCode()),
        ]);
    }

    public function store(Request $request, Store $store, ScheduleService $schedule, OrderService $orders, PlanService $plans): RedirectResponse
    {
        if (! $plans->canAcceptOrder($store)) {
            return redirect()->route('storefront.checkout.limit', $store);
        }

        if ($this->cart->isEmpty($store)) {
            return redirect()
                ->route('storefront.menu', $store)
                ->with('status', 'السلة فارغة. يمكن الاختيار من '.$store->catalogLabel().' أولاً.');
        }

        if ($this->cart->hasStockIssues($store)) {
            return redirect()
                ->route('storefront.cart', $store)
                ->withErrors(['cart' => 'بعض الكميات في السلة لم تعد متوفرة. عدّلي الكمية للمتابعة.']);
        }

        $scheduleRules = $store->isInstant()
            ? [
                'scheduled_date' => ['nullable', 'date_format:Y-m-d'],
                'scheduled_time' => ['nullable', 'date_format:H:i'],
            ]
            : [
                'scheduled_date' => ['required', 'date_format:Y-m-d'],
                'scheduled_time' => ['required', 'date_format:H:i'],
            ];

        $data = $request->validate(array_merge([
            'name' => ['required', 'string', 'min:2', 'max:80'],
            'phone' => ['required', 'string', 'min:7', 'max:20', 'regex:/^[0-9+\s\-()]+$/'],
            'phone_country' => ['nullable', 'string', Rule::in(array_map('strval', array_keys((array) config('app.countries', []))))],
            'fulfillment_type' => ['required', Rule::in(['delivery', 'pickup'])],
            'delivery_address' => ['nullable', 'required_if:fulfillment_type,delivery', 'string', 'min:8', 'max:300'],
            'payment_method' => ['required', Rule::in($store->allowedPaymentMethods())],
            'customer_notes' => ['nullable', 'string', 'max:500'],
            'consent' => ['accepted'],
        ], $scheduleRules), [
            'name.required' => 'الاسم مطلوب لمعرفة لمن يُجهّز الطلب.',
            'name.min' => 'الاسم قصير جداً.',
            'phone.required' => 'رقم الهاتف مطلوب للتواصل وتأكيد الطلب.',
            'phone.regex' => 'رقم الهاتف يحتوي رموزاً غير مسموحة.',
            'phone_country.in' => 'رمز الدولة المختار غير مدعوم.',
            'fulfillment_type.required' => 'طريقة الاستلام مطلوبة.',
            'fulfillment_type.in' => 'طريقة الاستلام غير متاحة.',
            'delivery_address.required_if' => 'عنوان التوصيل مطلوب عند اختيار التوصيل.',
            'delivery_address.min' => 'العنوان غير واضح — كتابة المنطقة والشارع ورقم البناية مطلوبة.',
            'scheduled_date.required' => 'تاريخ الاستلام أو التوصيل مطلوب.',
            'scheduled_date.date_format' => 'صيغة التاريخ غير صحيحة.',
            'scheduled_time.required' => 'وقت الاستلام أو التوصيل مطلوب.',
            'scheduled_time.date_format' => 'صيغة الوقت غير صحيحة.',
            'payment_method.required' => 'طريقة الدفع مطلوبة.',
            'payment_method.in' => 'طريقة الدفع غير متاحة.',
            'customer_notes.max' => 'الملاحظات طويلة جداً، يلزم اختصارها قليلاً.',
            'consent.accepted' => 'نحتاج موافقتك على استخدام بياناتك لإتمام الطلب.',
        ]);

        if ($data['fulfillment_type'] === 'delivery' && ! $store->delivery_enabled) {
            throw ValidationException::withMessages([
                'fulfillment_type' => 'التوصيل غير متاح حالياً لهذا المتجر.',
            ]);
        }

        if ($data['fulfillment_type'] === 'pickup' && ! $store->pickup_enabled) {
            throw ValidationException::withMessages([
                'fulfillment_type' => 'الاستلام من المتجر غير متاح حالياً.',
            ]);
        }

        if ($store->isInstant()) {
            // Ready-to-ship orders are placed for right now; the storefront
            // never asks the customer to pick a preparation slot.
            $data['scheduled_date'] = now()->toDateString();
            $data['scheduled_time'] = now()->format('H:i');
        } else {
            $schedule->assertValid($store, $data['scheduled_date'], $data['scheduled_time']);
        }

        $order = $orders->place($store, $data);

        return redirect()
            ->route('track.show', $order->public_token)
            ->with('status', 'وصل الطلب! الاحتفاظ برابط المتابعة، أو العودة إليه من «متابعة الطلبي» برقم الهاتف.');
    }

    /**
     * Shown to the customer instead of the checkout form once the store has
     * used up its monthly order allowance. Offers a direct WhatsApp to the store
     * and a second WhatsApp to platform support.
     */
    public function limit(Store $store, PlanService $plans): View|RedirectResponse
    {
        if ($plans->canAcceptOrder($store)) {
            return redirect()->route('storefront.checkout', $store);
        }

        $items = $this->cart->items($store);
        $lines = $items->map(fn ($item) => '• '.$item['product']->name.' ×'.$item['quantity'])->implode("\n");

        return $this->render($store, 'storefront.checkout-limit', [
            'items' => $items,
            'storeMessage' => $lines
                ? "مرحباً، المتجر وصل حده الشهري وأنا أود الطلب:\n".$lines
                : 'مرحباً، أود الاستفسار عن الطلب.',
            'supportWhatsapp' => (string) config('plans.support.whatsapp'),
            'supportName' => (string) config('plans.support.name'),
        ]);
    }
}
