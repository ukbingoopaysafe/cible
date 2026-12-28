<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class RentalDealRenewal extends Model
{
    protected $guarded = ['id'];

    protected function casts(): array
    {
        return [
            'renewal_date' => 'date',
            'rental_term_count' => 'integer',
            'agreed_total_value' => 'decimal:2',
        ];
    }

    public function deal(): BelongsTo
    {
        return $this->belongsTo(RentalDeal::class, 'deal_id');
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}
