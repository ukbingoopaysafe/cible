<?php

namespace App\Models;

use App\Models\Concerns\HasCustomerIdentity;
use App\Models\Concerns\HasContactPhoneNumbers;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class RentalCustomer extends Model
{
    use HasCustomerIdentity;
    use HasContactPhoneNumbers;
    use SoftDeletes;

    protected function casts(): array
    {
        return [
            'lead_source_referrer_unknown' => 'boolean',
        ];
    }

    public function leadSource(): BelongsTo
    {
        return $this->belongsTo(RentalLeadSource::class, 'lead_source_id');
    }

    public function requests(): HasMany
    {
        return $this->hasMany(RentalRequest::class, 'customer_id');
    }

    public function customerFollowUps(): HasMany
    {
        return $this->hasMany(RentalCustomerFollowUp::class, 'customer_id');
    }
}
