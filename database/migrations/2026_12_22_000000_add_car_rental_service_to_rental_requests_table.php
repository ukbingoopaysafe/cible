<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('rental_requests', function (Blueprint $table): void {
            $table->string('service_type', 32)->default('property')->after('id');
            $table->string('car_stage', 32)->nullable()->after('stage');
            $table->string('car_driver_option', 24)->nullable();
            $table->date('car_pickup_date')->nullable();
            $table->date('car_return_date')->nullable();
            $table->string('car_type_preference')->nullable();
            $table->decimal('car_budget_declared', 15, 2)->nullable();
            $table->decimal('car_budget_targeted', 15, 2)->nullable();
            $table->string('car_budget_currency', 3)->nullable();
            $table->string('car_budget_basis', 16)->nullable();
            $table->foreignId('area_id')->nullable()->change();
        });

        if (! DB::table('rental_request_close_reasons')->where('key', 'car_unavailable')->exists()) {
            DB::table('rental_request_close_reasons')->insert([
                'key' => 'car_unavailable',
                'name' => 'لم تتوفر سيارة مناسبة',
                'is_other' => false,
                'is_active' => true,
                'sort_order' => 100,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }

    public function down(): void
    {
        $hasCarData = DB::table('rental_requests')->where(function ($query): void {
            foreach ([
                'car_stage',
                'car_driver_option',
                'car_pickup_date',
                'car_return_date',
                'car_type_preference',
                'car_budget_declared',
                'car_budget_targeted',
                'car_budget_currency',
                'car_budget_basis',
            ] as $column) {
                $query->orWhereNotNull($column);
            }
        })->exists();

        if (DB::table('rental_requests')->where('service_type', '!=', 'property')->exists()
            || DB::table('rental_requests')->whereNull('area_id')->exists()
            || $hasCarData) {
            throw new RuntimeException('Cannot roll back while car rental requests or car service data exist.');
        }

        $carUnavailableReasonId = DB::table('rental_request_close_reasons')->where('key', 'car_unavailable')->value('id');
        if ($carUnavailableReasonId && DB::table('rental_requests')->where('outcome_reason_id', $carUnavailableReasonId)->exists()) {
            throw new RuntimeException('Cannot roll back while the car rental close reason is used by a request.');
        }

        Schema::table('rental_requests', function (Blueprint $table): void {
            $table->foreignId('area_id')->nullable(false)->change();
            $table->dropColumn([
                'service_type',
                'car_stage',
                'car_driver_option',
                'car_pickup_date',
                'car_return_date',
                'car_type_preference',
                'car_budget_declared',
                'car_budget_targeted',
                'car_budget_currency',
                'car_budget_basis',
            ]);
        });

        DB::table('rental_request_close_reasons')->where('key', 'car_unavailable')->delete();
    }
};
