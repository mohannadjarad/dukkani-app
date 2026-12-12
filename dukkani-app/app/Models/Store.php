<?php

namespace App\Models;

use App\Enums\OrderMode;
use App\Enums\StoreType;
use App\Services\ImageService;
use App\Support\Money;
use App\Support\Phone;
use App\Support\StorePalette;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Store extends Model
{
    use HasFactory;

    protected $fillable = [
        'owner_id', 'name', 'slug', 'order_prefix', 'tagline', 'description', 'logo_path',
        'logo_public_id', 'cover_path', 'cover_public_id', 'phone', 'whatsapp',
        'instagram', 'city', 'address',
        'currency', 'country_code', 'delivery_fee_fils', 'pickup_enabled',
        'delivery_enabled', 'lead_time_hours', 'bank_name', 'bank_account_name',
        'bank_iban', 'timezone',
        'status', 'store_type', 'order_mode', 'theme_color', 'dashboard_theme_color', 'onboarding_completed_at', 'shared_at',
        'plan', 'plan_expires_at', 'is_trial', 'order_limit_override', 'first_paid_at',
    ];

    protected function casts(): array
    {
        return [
            'store_type' => StoreType::class,
            'order_mode' => OrderMode::class,
            'delivery_fee_fils' => 'integer',
            'pickup_enabled' => 'boolean',
            'delivery_enabled' => 'boolean',
            'lead_time_hours' => 'integer',
            'onboarding_completed_at' => 'datetime',
            'shared_at' => 'datetime',
            'plan_expires_at' => 'datetime',
            'is_trial' => 'boolean',
            'order_limit_override' => 'integer',
            'first_paid_at' => 'datetime',
        ];
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    /**
     * Older rows and freshly-created test stores may not have the new columns
     * populated in memory, so the fallback keeps every store valid.
     */
    public function type(): StoreType
    {
        return $this->store_type instanceof StoreType ? $this->store_type : StoreType::Food;
    }

    public function orderMode(): OrderMode
    {
        return $this->order_mode instanceof OrderMode
            ? $this->order_mode
            : $this->type()->defaultOrderMode();
    }

    public function isInstant(): bool
    {
        return $this->orderMode()->isInstant();
    }

    /**
     * The seller's custom palette, or an empty array when the store uses the
     * default palette that ships with its type.
     *
     * @return array<string, string>|array{}
     */
    public function palette(): array
    {
        return StorePalette::tokens($this->theme_color);
    }

    /** The dashboard keeps its own colour so changing one never resets the other. */
    public function dashboardPalette(): array
    {
        return StorePalette::tokens($this->dashboard_theme_color);
    }

    public function catalogLabel(): string
    {
        return $this->type()->catalogLabel();
    }

    public function catalogCta(): string
    {
        return $this->type()->catalogCta();
    }

    public function fullCatalogLabel(): string
    {
        return $this->type() === StoreType::Food ? 'المنيو الكامل' : 'كل المنتجات';
    }

    public function owner(): BelongsTo
    {
        return $this->belongsTo(User::class, 'owner_id');
    }

    public function hours(): HasMany
    {
        return $this->hasMany(StoreHour::class)->orderBy('day_of_week');
    }

    public function blockedDates(): HasMany
    {
        return $this->hasMany(BlockedDate::class)->orderBy('date');
    }

    public function categories(): HasMany
    {
        return $this->hasMany(Category::class)->orderBy('sort_order');
    }

    public function products(): HasMany
    {
        return $this->hasMany(Product::class);
    }

    public function customers(): HasMany
    {
        return $this->hasMany(Customer::class);
    }

    public function orders(): HasMany
    {
        return $this->hasMany(Order::class);
    }

    public function notifications(): HasMany
    {
        return $this->hasMany(StoreNotification::class);
    }

    public function messageLogs(): HasMany
    {
        return $this->hasMany(MessageLog::class);
    }

    public function imageUrl(?string $path = null, string $transform = 'f_auto,q_auto,w_800'): ?string
    {
        $path ??= $this->logo_path;

        if (! $path) {
            return null;
        }

        if (str_starts_with($path, 'http')) {
            $images = app(ImageService::class);

            if ($local = $images->localStoragePath($path)) {
                return asset('storage/'.$local);
            }

            return $images->url($path, $transform);
        }

        return str_starts_with($path, 'images/')
            ? asset($path)
            : asset('storage/'.$path);
    }

    public function logoUrl(): ?string
    {
        return $this->imageUrl($this->logo_path);
    }

    public function coverUrl(): ?string
    {
        // A cover is its own asset. When it is missing the storefront shows the
        // store's initial; the logo has its own spot in the header instead.
        return $this->cover_path ? $this->imageUrl($this->cover_path) : null;
    }

    public function todayHours(): ?StoreHour
    {
        $day = (int) now()->dayOfWeek;

        return $this->hours->firstWhere('day_of_week', $day)
            ?? $this->hours()->where('day_of_week', $day)->first();
    }

    public function isOpenNow(): bool
    {
        $today = $this->todayHours();

        if (! $today || $today->is_closed || ! $today->open_time || ! $today->close_time) {
            return false;
        }

        $now = now()->format('H:i:s');
        $open = $today->open_time;
        $close = $today->close_time;

        if ($close < $open) {
            return $now >= $open || $now <= $close;
        }

        return $now >= $open && $now <= $close;
    }

    /**
     * Country dial code used to normalize phone numbers, for example 962 for
     * Jordan or 970 for Palestine.
     */
    public function dialCode(): string
    {
        return $this->country_code ?: '962';
    }

    public function currencyCode(): string
    {
        return strtoupper($this->currency ?: (string) config('app.currency', 'JOD'));
    }

    public function currencySymbol(): string
    {
        return Money::symbol($this->currencyCode());
    }

    /**
     * Payment methods this store may offer, in display order. CliQ is only
     * available in Jordan.
     */
    public function allowedPaymentMethods(): array
    {
        $methods = ['cash'];

        if (in_array($this->dialCode(), config('payments.cliq_countries', ['962']), true)) {
            $methods[] = 'cliq';
        }

        // Bank transfer only makes sense once the customer can see where to
        // send the money. Stores without complete details simply don't get it.
        if ($this->hasBankDetails()) {
            $methods[] = 'bank_transfer';
        }

        return $methods;
    }

    /**
     * Whether the store has configured bank-transfer details the customer can
     * pay the full order amount to. A bank name and an IBAN are the minimum.
     */
    public function hasBankDetails(): bool
    {
        return filled($this->bank_name) && filled($this->bank_iban);
    }

    public function whatsappLink(?string $text = null): string
    {
        return Phone::whatsappLink($this->whatsapp ?: $this->phone, $text, $this->dialCode())
            ?? 'https://wa.me/'.$this->dialCode().'790000000';
    }

    public function mapsUrl(): string
    {
        return 'https://www.google.com/maps/search/?api=1&query='.rawurlencode(($this->address ?: '').' '.($this->city ?: 'عمان'));
    }

    public function activeProducts(): HasMany
    {
        return $this->products()->where('is_active', true);
    }

    /** Whether the storefront already has at least one product. */
    public function hasProducts(): bool
    {
        return $this->products()->exists();
    }

    /** Onboarding is done only once a product exists and the link was shared. */
    public function onboardingComplete(): bool
    {
        return $this->onboarding_completed_at !== null;
    }

    /**
     * The seller copied or shared her store link for the first time. Stamps
     * shared_at once, then finishes onboarding when a product already exists.
     */
    public function markLinkShared(): void
    {
        if ($this->shared_at === null) {
            $this->forceFill(['shared_at' => now()])->save();
        }

        $this->finishOnboardingIfReady();
    }

    /**
     * Finish onboarding the moment both halves exist — a product and a shared
     * link — and never before. Both actions call this so the order does not
     * matter: add a product first or share first, the store completes either way.
     */
    public function finishOnboardingIfReady(): void
    {
        if ($this->onboarding_completed_at === null && $this->hasProducts() && $this->shared_at !== null) {
            $this->forceFill(['onboarding_completed_at' => now()])->save();
        }
    }
}
