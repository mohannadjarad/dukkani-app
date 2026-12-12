<?php

namespace App\Models;

use App\Enums\StoreType;
use App\Services\ImageService;
use App\Support\Money;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Product extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'store_id', 'category_id', 'name', 'slug', 'description', 'price_fils',
        'image_path', 'image_public_id', 'image_broken_at', 'lead_time_hours',
        'track_stock', 'stock_quantity', 'is_active', 'is_featured', 'sort_order',
    ];

    protected function casts(): array
    {
        return [
            'price_fils' => 'integer',
            'lead_time_hours' => 'integer',
            'track_stock' => 'boolean',
            'stock_quantity' => 'integer',
            'is_active' => 'boolean',
            'is_featured' => 'boolean',
            'sort_order' => 'integer',
            'image_broken_at' => 'datetime',
        ];
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    public function store(): BelongsTo
    {
        return $this->belongsTo(Store::class);
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function options(): HasMany
    {
        return $this->hasMany(ProductOption::class)->orderBy('sort_order');
    }

    public function orderItems(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }

    public function scopeFeatured(Builder $query): Builder
    {
        return $query->where('is_featured', true);
    }

    public function tracksStock(): bool
    {
        return (bool) $this->track_stock;
    }

    /** Null means unlimited; a number is the maximum the customer may order. */
    public function availableQuantity(): ?int
    {
        return $this->tracksStock() ? max(0, (int) $this->stock_quantity) : null;
    }

    public function isSoldOut(): bool
    {
        return $this->tracksStock() && (int) $this->stock_quantity <= 0;
    }

    public function isLowStock(): bool
    {
        return $this->tracksStock()
            && (int) $this->stock_quantity > 0
            && (int) $this->stock_quantity <= 5;
    }

    public function stockLabel(): string
    {
        if (! $this->tracksStock()) {
            return 'متوفر';
        }

        if ($this->isSoldOut()) {
            return 'نفدت الكمية';
        }

        return 'باقي '.$this->stock_quantity.' '.($this->stock_quantity === 1 ? 'قطعة' : 'قطع');
    }

    public function imageUrl(?StoreType $type = null): string
    {
        return $this->resolveImageUrl('f_auto,q_auto,w_800', $type);
    }

    public function thumbnailUrl(?StoreType $type = null): string
    {
        return $this->resolveImageUrl('f_auto,q_auto,w_400', $type);
    }

    /** The card image visitors actually see: a dead link falls back cleanly. */
    public function displayThumbnailUrl(?StoreType $type = null): string
    {
        return $this->imageIsBroken() ? static::placeholderUrl($type) : $this->thumbnailUrl($type);
    }

    /** The large image visitors actually see: a dead link falls back cleanly. */
    public function displayImageUrl(?StoreType $type = null): string
    {
        return $this->imageIsBroken() ? static::placeholderUrl($type) : $this->imageUrl($type);
    }

    /**
     * The neutral product graphic, picked to match the kind of shop. A real
     * store never shows another brand's artwork.
     */
    public static function placeholderUrl(?StoreType $type = null): string
    {
        $file = match ($type) {
            StoreType::Fashion => 'placeholder-fashion.svg',
            StoreType::Gifts => 'placeholder-gifts.svg',
            StoreType::General => 'placeholder-general.svg',
            default => 'placeholder-product.svg',
        };

        return asset('images/'.$file);
    }

    public function hasImage(): bool
    {
        return filled($this->image_path);
    }

    /**
     * A stored image that no longer loads — a dead link, a deleted Cloudinary
     * asset, or a 404. Products with no image at all are not "broken", they
     * simply show the neutral placeholder.
     */
    public function imageIsBroken(): bool
    {
        return $this->hasImage() && $this->image_broken_at !== null;
    }

    /** Owner-facing sentence naming the product, or null when the image is fine. */
    public function imageIssueText(): ?string
    {
        return $this->imageIsBroken()
            ? 'في مشكلة في صورة المنتج «'.$this->name.'» — الرابط المخزَّن ما بيفتح.'
            : null;
    }

    /** Flag the image as broken. Returns true only when the state changed. */
    public function markImageBroken(): bool
    {
        if (! $this->hasImage() || $this->image_broken_at !== null) {
            return false;
        }

        $this->forceFill(['image_broken_at' => now()])->saveQuietly();

        return true;
    }

    /** Clear the flag once the image loads again. */
    public function markImageHealthy(): bool
    {
        if ($this->image_broken_at === null) {
            return false;
        }

        $this->forceFill(['image_broken_at' => null])->saveQuietly();

        return true;
    }

    /** @param  Builder<Product>  $query */
    public function scopeWithImageIssue(Builder $query): Builder
    {
        return $query->whereNotNull('image_path')->whereNotNull('image_broken_at');
    }

    protected function resolveImageUrl(string $transform, ?StoreType $type = null): string
    {
        if (! $this->image_path) {
            return static::placeholderUrl($type);
        }

        if (str_starts_with($this->image_path, 'http')) {
            $images = app(ImageService::class);

            // Legacy local uploads stored an APP_URL-based link. Resolve it
            // against the host the visitor is actually using.
            if ($local = $images->localStoragePath($this->image_path)) {
                return asset('storage/'.$local);
            }

            return $images->url($this->image_path, $transform);
        }

        return str_starts_with($this->image_path, 'images/')
            ? asset($this->image_path)
            : asset('storage/'.$this->image_path);
    }

    public function priceFormatted(): string
    {
        return Money::format($this->price_fils);
    }

    public function minLeadTime(): int
    {
        return $this->lead_time_hours ?: ($this->store?->lead_time_hours ?? 48);
    }
}
