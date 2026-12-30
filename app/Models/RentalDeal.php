<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class RentalDeal extends Model
{
    protected $guarded = ['id'];

    protected function casts(): array
    {
        return [
            'deal_date' => 'date',
            'effective_end_date' => 'date',
            'agreed_total_value' => 'decimal:2',
            'unit_area' => 'decimal:2',
        ];
    }

    public function request(): BelongsTo { return $this->belongsTo(RentalRequest::class); }
    public function customer(): BelongsTo { return $this->belongsTo(RentalCustomer::class); }
    public function broker(): BelongsTo { return $this->belongsTo(RentalBroker::class); }
    public function recommendation(): BelongsTo { return $this->belongsTo(RentalRecommendation::class, 'recommendation_id'); }
    public function commissions(): HasMany { return $this->hasMany(RentalDealCommission::class, 'deal_id'); }
    public function renewals(): HasMany { return $this->hasMany(RentalDealRenewal::class, 'deal_id')->orderBy('renewal_date')->orderBy('id'); }

    public function computeEffectiveEndDate(): ?Carbon
    {
        if (! $this->deal_date || ! $this->rental_term || ! $this->rental_term_count) {
            return null;
        }

        $currentEnd = self::addTerm(Carbon::parse($this->deal_date), (string) $this->rental_term, (int) $this->rental_term_count);

        $renewals = $this->relationLoaded('renewals')
            ? $this->renewals
            : $this->renewals()->get();

        foreach ($renewals as $renewal) {
            if (! $renewal->renewal_date || ! $renewal->rental_term || ! $renewal->rental_term_count) {
                continue;
            }
            $renewalDate = Carbon::parse($renewal->renewal_date)->startOfDay();
            $anchor = $currentEnd->greaterThan($renewalDate) ? $currentEnd->copy() : $renewalDate;
            $currentEnd = self::addTerm($anchor, (string) $renewal->rental_term, (int) $renewal->rental_term_count);
        }

        return $currentEnd;
    }

    public function syncEffectiveEndDate(): void
    {
        $this->loadMissing('renewals');
        $endDate = $this->computeEffectiveEndDate();
        $this->updateQuietly(['effective_end_date' => $endDate?->toDateString()]);
    }

    public function isCurrentlyInRentalPeriod(): bool
    {
        $endDate = $this->effective_end_date ?? $this->computeEffectiveEndDate();

        return $endDate !== null && Carbon::parse($endDate)->startOfDay()->greaterThanOrEqualTo(today());
    }

    private static function addTerm(Carbon $start, string $term, int $count): Carbon
    {
        $date = $start->copy()->startOfDay();

        return match ($term) {
            'daily' => $date->addDays($count),
            'monthly' => $date->addMonthsNoOverflow($count),
            'half_yearly' => $date->addMonthsNoOverflow($count * 6),
            'yearly' => $date->addYearsNoOverflow($count),
            default => $date,
        };
    }
}
