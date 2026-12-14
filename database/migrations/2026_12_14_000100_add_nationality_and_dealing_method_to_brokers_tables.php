<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        foreach (['rental_brokers', 'resale_brokers'] as $tableName) {
            Schema::table($tableName, function (Blueprint $table): void {
                $table->string('nationality', 100)->nullable()->after('name');
                $table->text('dealing_method')->nullable()->after('nationality');
            });
        }
    }

    public function down(): void
    {
        foreach (['rental_brokers', 'resale_brokers'] as $tableName) {
            Schema::table($tableName, function (Blueprint $table): void {
                $table->dropColumn(['nationality', 'dealing_method']);
            });
        }
    }
};
