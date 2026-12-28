<?php

namespace App\Enums;

enum RentalRequestServiceType: string
{
    case Property = 'property';
    case Car = 'car';

    public function includesProperty(): bool
    {
        return $this !== self::Car;
    }

    public function includesCar(): bool
    {
        return $this !== self::Property;
    }

    public function label(): string
    {
        return match ($this) {
            self::Property => 'إيجار عقاري',
            self::Car => 'تأجير سيارة',
        };
    }

    /** @return array<string, string> */
    public static function options(): array
    {
        return array_combine(
            array_map(static fn (self $type): string => $type->value, self::cases()),
            array_map(static fn (self $type): string => $type->label(), self::cases()),
        );
    }
}
