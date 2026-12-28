<?php

namespace App\Enums;

enum CarRentalRequestStage: string
{
    case Intake = 'car_intake';
    case FollowUp = 'car_follow_up';
    case Rented = 'car_rented';
    case Unfulfilled = 'car_unfulfilled';

    public function label(): string
    {
        return match ($this) {
            self::Intake => 'استقبال',
            self::FollowUp => 'متابعة',
            self::Rented => 'تم التأجير',
            self::Unfulfilled => 'لم يتم التأجير',
        };
    }

    /** @return array<string, string> */
    public static function options(): array
    {
        return array_combine(
            array_map(static fn (self $stage): string => $stage->value, self::cases()),
            array_map(static fn (self $stage): string => $stage->label(), self::cases()),
        );
    }
}
