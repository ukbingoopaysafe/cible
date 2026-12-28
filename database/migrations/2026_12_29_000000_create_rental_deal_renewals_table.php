<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('rental_deal_renewals', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('deal_id')->constrained('rental_deals')->cascadeOnDelete();
            $table->date('renewal_date');
            $table->string('rental_term', 20);
            $table->unsignedSmallInteger('rental_term_count');
            $table->string('payment_schedule', 20);
            $table->decimal('agreed_total_value', 15, 2);
            $table->string('currency', 3);
            $table->text('notes')->nullable();
            $table->foreignId('created_by')->constrained('users')->restrictOnDelete();
            $table->timestamps();

            $table->index(['deal_id', 'renewal_date', 'id'], 'rental_deal_renewals_history_idx');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('rental_deal_renewals');
    }
};
