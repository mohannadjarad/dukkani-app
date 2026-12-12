<?php

namespace App\Enums;

enum OrderMode: string
{
    case Scheduled = 'scheduled';
    case Instant = 'instant';

    public function label(): string
    {
        return match ($this) {
            self::Scheduled => 'حسب الموعد',
            self::Instant => 'فوري / جاهز للشحن',
        };
    }

    public function description(): string
    {
        return match ($this) {
            self::Scheduled => 'العميل يختار تاريخ ووقت الاستلام أو التوصيل حسب مدة التحضير.',
            self::Instant => 'العميل يطلب مباشرة دون تحديد موعد، ويُجهّز الطلب من المخزون الجاهز.',
        };
    }

    public function isInstant(): bool
    {
        return $this === self::Instant;
    }

    /** @return array<string, string> */
    public static function options(): array
    {
        return collect(self::cases())->mapWithKeys(fn (self $mode) => [$mode->value => $mode->label()])->all();
    }
}
