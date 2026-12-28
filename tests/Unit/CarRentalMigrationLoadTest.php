<?php

namespace Tests\Unit;

use Illuminate\Database\Migrations\Migration;
use Tests\TestCase;

class CarRentalMigrationLoadTest extends TestCase
{
    public function test_car_rental_migration_loads_without_php_warning(): void
    {
        $migration = require database_path('migrations/2026_12_22_000000_add_car_rental_service_to_rental_requests_table.php');

        $this->assertInstanceOf(Migration::class, $migration);
    }
}
