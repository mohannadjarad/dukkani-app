<?php

namespace App\Services;

use App\Models\Product;
use App\Models\Store;
use Illuminate\Support\Collection;
use Illuminate\Validation\ValidationException;

class CartService
{
    public function raw(Store $store): array
    {
        return session()->get('cart.'.$store->id, []);
    }

    public function put(Store $store, array $lines): void
    {
        session()->put('cart.'.$store->id, $lines);
    }

    public function add(Store $store, Product $product, int $quantity, array $optionValueIds = [], ?string $notes = null): string
    {
        abort_unless($product->store_id === $store->id, 404);

        if (! $product->is_active) {
            throw ValidationException::withMessages(['product' => 'هذا المنتج غير متوفر حالياً.']);
        }

        $quantity = max(1, min(20, $quantity));
        $product->loadMissing('options.values');

        $selected = [];

        foreach ($product->options as $option) {
            $value = $option->values->firstWhere('id', (int) ($optionValueIds[$option->id] ?? 0));

            if ($option->is_required && ! $value) {
                throw ValidationException::withMessages(['options' => "الرجاء اختيار «{$option->name}»."]);
            }

            if ($value) {
                $selected[] = [
                    'option_id' => $option->id,
                    'value_id' => $value->id,
                    'name' => $option->name,
                    'value' => $value->value,
                    'delta' => (int) $value->price_delta_fils,
                ];
            }
        }

        $key = $this->lineKey($product->id, $selected);
        $lines = $this->raw($store);
        $existing = $lines[$key] ?? null;
        $totalQuantity = min(20, ($existing['quantity'] ?? 0) + $quantity);

        if ($product->isSoldOut()) {
            throw ValidationException::withMessages(['product' => 'نفدت الكمية من «'.$product->name.'».']);
        }

        if ($product->tracksStock() && $totalQuantity > $product->stock_quantity) {
            throw ValidationException::withMessages([
                'quantity' => 'المتوفر من «'.$product->name.'» هو '.max(0, (int) $product->stock_quantity).' فقط.',
            ]);
        }

        $lines[$key] = [
            'product_id' => $product->id,
            'quantity' => $totalQuantity,
            'options' => $selected,
            'notes' => $notes ?: ($existing['notes'] ?? null),
        ];

        $this->put($store, $lines);

        return $key;
    }

    public function updateQuantity(Store $store, string $key, int $quantity): void
    {
        $lines = $this->raw($store);

        if (! isset($lines[$key])) {
            return;
        }

        if ($quantity <= 0) {
            unset($lines[$key]);
            $this->put($store, $lines);

            return;
        }

        $product = Product::find($lines[$key]['product_id']);

        if ($product?->tracksStock() && $quantity > $product->stock_quantity) {
            throw ValidationException::withMessages([
                'quantity' => 'المتوفر من «'.$product->name.'» هو '.max(0, (int) $product->stock_quantity).' فقط.',
            ]);
        }

        $lines[$key]['quantity'] = min(20, $quantity);

        $this->put($store, $lines);
    }

    public function remove(Store $store, string $key): void
    {
        $lines = $this->raw($store);
        unset($lines[$key]);
        $this->put($store, $lines);
    }

    public function clear(Store $store): void
    {
        session()->forget('cart.'.$store->id);
    }

    /** @return Collection<int, array<string, mixed>> */
    public function items(Store $store): Collection
    {
        $lines = $this->raw($store);

        if (empty($lines)) {
            return collect();
        }

        $products = Product::whereIn('id', collect($lines)->pluck('product_id')->all())
            ->get()
            ->keyBy('id');

        return collect($lines)
            ->map(function (array $line, string $key) use ($products) {
                $product = $products->get($line['product_id']);

                if (! $product) {
                    return null;
                }

                $delta = collect($line['options'] ?? [])->sum('delta');
                $unit = $product->price_fils + $delta;
                $quantity = (int) $line['quantity'];
                $available = $product->availableQuantity();

                return [
                    'key' => $key,
                    'product' => $product,
                    'quantity' => $quantity,
                    'options' => $line['options'] ?? [],
                    'notes' => $line['notes'] ?? null,
                    'unit_price_fils' => $unit,
                    'line_total_fils' => $unit * $quantity,
                    'max_quantity' => min(20, $available ?? 20),
                    'stock_issue' => ! $product->is_active
                        || $product->isSoldOut()
                        || ($available !== null && $quantity > $available),
                ];
            })
            ->filter()
            ->values();
    }

    public function subtotal(Store $store): int
    {
        return (int) $this->items($store)->sum('line_total_fils');
    }

    public function count(Store $store): int
    {
        return (int) $this->items($store)->sum('quantity');
    }

    public function isEmpty(Store $store): bool
    {
        return $this->items($store)->isEmpty();
    }

    public function hasStockIssues(Store $store): bool
    {
        return $this->items($store)->contains(fn ($item) => $item['stock_issue']);
    }

    public function deliveryFee(Store $store, string $fulfillment = 'delivery'): int
    {
        return $fulfillment === 'delivery' && $store->delivery_enabled
            ? $store->delivery_fee_fils
            : 0;
    }

    protected function lineKey(int $productId, array $selected): string
    {
        $values = collect($selected)->pluck('value_id')->sort()->implode('-');

        return substr(md5($productId.'|'.$values), 0, 12);
    }
}
