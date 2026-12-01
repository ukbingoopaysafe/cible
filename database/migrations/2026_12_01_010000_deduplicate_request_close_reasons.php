<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        foreach ([
            ['reasons' => 'rental_request_close_reasons', 'requests' => 'rental_requests'],
            ['reasons' => 'resale_request_close_reasons', 'requests' => 'resale_requests'],
        ] as $tables) {
            $rows = DB::table($tables['reasons'])
                ->orderBy('id')
                ->get(['id', 'name']);

            $canonicalByName = [];
            foreach ($rows as $row) {
                $normalized = trim((string) $row->name);
                if (! isset($canonicalByName[$normalized])) {
                    $canonicalByName[$normalized] = (int) $row->id;
                    continue;
                }

                $canonicalId = $canonicalByName[$normalized];
                DB::table($tables['requests'])
                    ->where('outcome_reason_id', $row->id)
                    ->update(['outcome_reason_id' => $canonicalId]);

                DB::table($tables['reasons'])
                    ->where('id', $row->id)
                    ->delete();
            }

            Schema::table($tables['reasons'], function (Blueprint $table): void {
                $table->unique('name');
            });
        }
    }

    public function down(): void
    {
        foreach (['rental_request_close_reasons', 'resale_request_close_reasons'] as $tableName) {
            Schema::table($tableName, function (Blueprint $table): void {
                $table->dropUnique(['name']);
            });
        }
    }
};
