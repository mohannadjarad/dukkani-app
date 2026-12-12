<?php

namespace App\Enums;

enum StoreType: string
{
    case Food = 'food';
    case Fashion = 'fashion';
    case Gifts = 'gifts';
    case General = 'general';

    public function label(): string
    {
        return match ($this) {
            self::Food => 'طعام وحلويات',
            self::Fashion => 'أزياء وإكسسوارات',
            self::Gifts => 'هدايا وتغليف',
            self::General => 'متجر عام',
        };
    }

    public function shortLabel(): string
    {
        return match ($this) {
            self::Food => 'مخبز أو مطبخ منزلي',
            self::Fashion => 'ملابس وإكسسوارات',
            self::Gifts => 'هدايا وبوكسات',
            self::General => 'منتجات متنوعة',
        };
    }

    public function description(): string
    {
        return match ($this) {
            self::Food => 'كيك، حلويات، أطباق منزلية، أو طلبات تُحضّر حسب الطلب.',
            self::Fashion => 'ملابس، عباءات، حقائب، وأحذية جاهزة للشحن.',
            self::Gifts => 'هدايا، بوكسات مناسبات، وتغليف أنيق جاهز للتسليم.',
            self::General => 'أي منتج آخر جاهز للشحن أو للاستلام الفوري.',
        };
    }

    public function icon(): string
    {
        return match ($this) {
            self::Food => 'M12 8.25v-1.5m0 1.5c-1.355 0-2.697.056-4.024.166C6.845 8.51 6 9.473 6 10.608v2.513m6-4.871c1.355 0 2.697.056 4.024.166C17.155 8.51 18 9.473 18 10.608v2.513M15 8.25v-1.5m-6 1.5v-1.5m12 9.75-1.5.75a3.354 3.354 0 0 1-3 0 3.354 3.354 0 0 0-3 0 3.354 3.354 0 0 1-3 0 3.354 3.354 0 0 0-3 0 3.354 3.354 0 0 1-3 0L3 15.75m18-6.75v6.75a1.5 1.5 0 0 1-1.5 1.5H4.5A1.5 1.5 0 0 1 3 15.75V9m18 0a1.5 1.5 0 0 0-1.5-1.5H4.5A1.5 1.5 0 0 0 3 9',
            self::Fashion => 'M15.75 10.5V6a3.75 3.75 0 1 0-7.5 0v4.5m11.356-1.993 1.263 12c.07.665-.45 1.243-1.119 1.243H4.25a1.125 1.125 0 0 1-1.12-1.243l1.264-12A1.125 1.125 0 0 1 5.513 7.5h12.974c.576 0 1.059.435 1.119 1.007ZM8.625 10.5a.375.375 0 1 1-.75 0 .375.375 0 0 1 .75 0Zm7.5 0a.375.375 0 1 1-.75 0 .375.375 0 0 1 .75 0Z',
            self::Gifts => 'M21 11.25v8.25a1.5 1.5 0 0 1-1.5 1.5H4.5a1.5 1.5 0 0 1-1.5-1.5v-8.25M12 4.875A2.625 2.625 0 1 0 9.375 7.5H12m0-2.625V7.5m0-2.625A2.625 2.625 0 1 1 14.625 7.5H12m-8.25 3.75h16.5',
            self::General => 'M13.5 21v-7.5a.75.75 0 0 1 .75-.75h3a.75.75 0 0 1 .75.75V21m-4.5 0H2.36m11.14 0H18m0 0h3.64m-1.39 0V9.349M3.75 21V9.349m0 0a3.001 3.001 0 0 0 3.75-.615A2.993 2.993 0 0 0 9.75 9.75c.896 0 1.7-.393 2.25-1.016a2.993 2.993 0 0 0 2.25 1.016c.896 0 1.7-.393 2.25-1.015a3.001 3.001 0 0 0 3.75.614m-16.5 0a3.004 3.004 0 0 1-.621-4.72l1.189-1.19A1.5 1.5 0 0 1 5.378 3h13.243a1.5 1.5 0 0 1 1.06.44l1.19 1.189a3 3 0 0 1-.621 4.72',
        };
    }

    /**
     * Food is made to order; everything else is sold from ready stock unless
     * the owner changes the order mode later from settings.
     */
    public function defaultOrderMode(): OrderMode
    {
        return $this === self::Food ? OrderMode::Scheduled : OrderMode::Instant;
    }

    public function theme(): string
    {
        return 'theme-'.$this->value;
    }

    /** The accent colour the type starts with before the owner customises it. */
    public function defaultColor(): string
    {
        return match ($this) {
            self::Food => '#B25C38',
            self::Fashion => '#9C5A70',
            self::Gifts => '#2F6B57',
            self::General => '#4B5F8A',
        };
    }

    /** The word the storefront uses for its catalog. */
    public function catalogLabel(): string
    {
        return $this === self::Food ? 'المنيو' : 'المنتجات';
    }

    public function catalogCta(): string
    {
        return $this === self::Food ? 'عرض المنيو' : 'تسوّق الآن';
    }

    public function itemLabel(): string
    {
        return $this === self::Food ? 'منتج' : 'قطعة';
    }

    /** @return array<string, string> */
    public static function options(): array
    {
        return collect(self::cases())->mapWithKeys(fn (self $type) => [$type->value => $type->label()])->all();
    }
}
