<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        foreach (['rental_request_reassignments', 'resale_request_reassignments'] as $tableName) {
            Schema::table($tableName, function (Blueprint $table): void {
                $table->text('decision_reason')->nullable()->after('reason');
            });
        }
    }

    public function down(): void
    {
        foreach (['rental_request_reassignments', 'resale_request_reassignments'] as $tableName) {
            Schema::table($tableName, function (Blueprint $table): void {
                $table->dropColumn('decision_reason');
            });
        }
    }
};
