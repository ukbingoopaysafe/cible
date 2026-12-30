<?php

use App\Models\RentalDeal;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('rental_deals', function (Blueprint $table): void {
            $table->foreignId('recommendation_id')
                ->nullable()
                ->after('broker_id')
                ->constrained('rental_recommendations')
                ->nullOnDelete();

            $table->date('effective_end_date')
                ->nullable()
                ->after('payment_schedule')
                ->index('rental_deals_effective_end_date_idx');
        });

        if (Schema::hasTable('rental_deals') && Schema::hasTable('rental_deal_renewals')) {
            RentalDeal::query()->with('renewals')->chunkById(100, function ($deals): void {
                foreach ($deals as $deal) {
                    $endDate = $deal->computeEffectiveEndDate();
                    if ($endDate !== null) {
                        $deal->updateQuietly(['effective_end_date' => $endDate->toDateString()]);
                    }
                }
            });
        }
    }

    public function down(): void
    {
        Schema::table('rental_deals', function (Blueprint $table): void {
            $table->dropIndex('rental_deals_effective_end_date_idx');
            $table->dropConstrainedForeignId('recommendation_id');
            $table->dropColumn('effective_end_date');
        });
    }
};
