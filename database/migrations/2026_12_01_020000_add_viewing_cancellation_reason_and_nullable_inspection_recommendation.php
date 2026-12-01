<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        foreach (['rental', 'resale'] as $section) {
            $requestTable = "{$section}_requests";
            $recommendationTable = "{$section}_recommendations";
            $inspectionTable = "{$section}_field_inspections";
            $viewingTable = "{$section}_viewings";

            Schema::table($viewingTable, function (Blueprint $table): void {
                $table->text('cancellation_reason')->nullable()->after('rejection_reason');
            });

            Schema::table($inspectionTable, function (Blueprint $table) use ($requestTable): void {
                $table->foreignId('request_id')->nullable()->after('id')->constrained($requestTable)->restrictOnDelete();
                $table->unsignedBigInteger('recommendation_id')->nullable()->change();
            });

            $rows = DB::table($inspectionTable)
                ->join($recommendationTable, "{$inspectionTable}.recommendation_id", '=', "{$recommendationTable}.id")
                ->select(["{$inspectionTable}.id as inspection_id", "{$recommendationTable}.request_id as request_id"])
                ->get();

            foreach ($rows as $row) {
                DB::table($inspectionTable)
                    ->where('id', $row->inspection_id)
                    ->update(['request_id' => $row->request_id]);
            }
        }
    }

    public function down(): void
    {
        foreach (['rental', 'resale'] as $section) {
            Schema::table("{$section}_viewings", function (Blueprint $table): void {
                $table->dropColumn('cancellation_reason');
            });

            Schema::table("{$section}_field_inspections", function (Blueprint $table): void {
                $table->dropConstrainedForeignId('request_id');
            });
        }
    }
};
