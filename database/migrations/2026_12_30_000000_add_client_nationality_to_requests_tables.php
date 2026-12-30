<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('rental_requests', function (Blueprint $table): void {
            $table->string('client_nationality', 100)->nullable()->after('broker_id');
        });

        Schema::table('resale_requests', function (Blueprint $table): void {
            $table->string('client_nationality', 100)->nullable()->after('broker_id');
        });
    }

    public function down(): void
    {
        Schema::table('rental_requests', function (Blueprint $table): void {
            $table->dropColumn('client_nationality');
        });

        Schema::table('resale_requests', function (Blueprint $table): void {
            $table->dropColumn('client_nationality');
        });
    }
};
