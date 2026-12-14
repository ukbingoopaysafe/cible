<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        foreach (['rental', 'resale'] as $department) {
            $customerTable = "{$department}_customers";
            $sourceTable = "{$department}_lead_sources";

            Schema::table($customerTable, function (Blueprint $table) use ($sourceTable): void {
                $table->foreignId('lead_source_id')->nullable()->after('nationality')->constrained($sourceTable)->nullOnDelete();
                $table->string('lead_source_other', 255)->nullable()->after('lead_source_id');
                $table->string('lead_source_referrer_name', 255)->nullable()->after('lead_source_other');
                $table->boolean('lead_source_referrer_unknown')->default(false)->after('lead_source_referrer_name');
            });
        }
    }

    public function down(): void
    {
        foreach (['rental', 'resale'] as $department) {
            $customerTable = "{$department}_customers";

            Schema::table($customerTable, function (Blueprint $table): void {
                $table->dropForeign(['lead_source_id']);
                $table->dropColumn([
                    'lead_source_id',
                    'lead_source_other',
                    'lead_source_referrer_name',
                    'lead_source_referrer_unknown',
                ]);
            });
        }
    }
};
