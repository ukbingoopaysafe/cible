<?php

namespace App\Enums;

enum CarRentalDriverOption: string
{
    case WithDriver = 'with_driver';
    case WithoutDriver = 'without_driver';

    public function label(): string
    {
        return match ($this) {
            self::WithDriver => 'بسائق',
            self::WithoutDriver => 'بدون سائق',
        };
    }

    /** @return array<string, string> */
    public static function options(): array
    {
        return array_combine(
            array_map(static fn (self $option): string => $option->value, self::cases()),
            array_map(static fn (self $option): string => $option->label(), self::cases()),
        );
    }
}
