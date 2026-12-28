<?php

namespace App\Enums;

enum CarRentalBudgetBasis: string
{
    case Daily = 'daily';
    case Monthly = 'monthly';
    case Total = 'total';

    public function label(): string
    {
        return match ($this) {
            self::Daily => 'يومي',
            self::Monthly => 'شهري',
            self::Total => 'إجمالي مدة الإيجار',
        };
    }

    /** @return array<string, string> */
    public static function options(): array
    {
        return array_combine(
            array_map(static fn (self $basis): string => $basis->value, self::cases()),
            array_map(static fn (self $basis): string => $basis->label(), self::cases()),
        );
    }
}
