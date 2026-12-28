<?php

namespace App\Models;

use App\Enums\CarRentalBudgetBasis;
use App\Enums\CarRentalDriverOption;
use App\Enums\CarRentalRequestStage;
use App\Enums\ContactParty;
use App\Enums\FloorPreference;
use App\Enums\RentalRequestServiceType;
use App\Enums\RentalRequestStage;
use App\Enums\RentalTerm;
use App\Enums\RequestClientCategory;
use App\Enums\RequestOutcome;
use App\Enums\RequestStatus;
use App\Enums\RequestUnitType;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class RentalRequest extends Model
{
    protected $guarded = ['id'];

    protected function casts(): array
    {
        return [
            'contact_party' => ContactParty::class,
            'service_type' => RentalRequestServiceType::class,
            'car_stage' => CarRentalRequestStage::class,
            'car_driver_option' => CarRentalDriverOption::class,
            'car_budget_basis' => CarRentalBudgetBasis::class,
            'car_pickup_date' => 'date',
            'car_return_date' => 'date',
            'car_budget_declared' => 'decimal:2',
            'car_budget_targeted' => 'decimal:2',
            'status' => RequestStatus::class,
            'stage' => RentalRequestStage::class,
            'outcome' => RequestOutcome::class,
            'rental_term' => RentalTerm::class,
            'rental_term_count' => 'integer',
            'unit_type' => RequestUnitType::class,
            'client_category' => RequestClientCategory::class,
            'floor_preference' => FloorPreference::class,
            'household' => 'boolean',
            'occupants' => 'integer',
            'elevator_required' => 'boolean',
            'next_follow_up_at' => 'datetime',
            'paused_at' => 'datetime',
            'resume_at' => 'datetime',
            'resume_follow_up_at' => 'datetime',
            'closed_at' => 'datetime',
            'budget_declared' => 'decimal:2',
            'budget_targeted' => 'decimal:2',
            'broker_phone_numbers_snapshot' => 'array',
            'lead_source_referrer_unknown' => 'boolean',
        ];
    }

    public function includesPropertyRental(): bool
    {
        return ($this->service_type ?? RentalRequestServiceType::Property)->includesProperty();
    }

    public function includesCarRental(): bool
    {
        return ($this->service_type ?? RentalRequestServiceType::Property)->includesCar();
    }

    public function customer(): BelongsTo
    {
        return $this->belongsTo(RentalCustomer::class)->withTrashed();
    }

    public function broker(): BelongsTo
    {
        return $this->belongsTo(RentalBroker::class);
    }

    public function area(): BelongsTo
    {
        return $this->belongsTo(RentalArea::class, 'area_id')->withTrashed();
    }

    public function leadSource(): BelongsTo
    {
        return $this->belongsTo(RentalLeadSource::class, 'lead_source_id');
    }

    public function closeReason(): BelongsTo
    {
        return $this->belongsTo(RentalRequestCloseReason::class, 'outcome_reason_id');
    }

    public function owner(): BelongsTo
    {
        return $this->belongsTo(User::class, 'owner_user_id');
    }

    public function reassignments(): HasMany
    {
        return $this->hasMany(RentalRequestReassignment::class, 'request_id');
    }

    public function activities(): HasMany
    {
        return $this->hasMany(RentalActivity::class, 'rental_request_id');
    }

    public function deal(): HasOne
    {
        return $this->hasOne(RentalDeal::class, 'request_id');
    }

    public function recommendations(): HasMany
    {
        return $this->hasMany(RentalRecommendation::class, 'request_id');
    }

    public function fieldInspections(): HasMany
    {
        return $this->hasMany(RentalFieldInspection::class, 'request_id');
    }

    public function viewings(): HasMany
    {
        return $this->hasMany(RentalViewing::class, 'request_id');
    }

    public function customerFollowUp(): HasOne
    {
        return $this->hasOne(RentalCustomerFollowUp::class, 'request_id');
    }
}
