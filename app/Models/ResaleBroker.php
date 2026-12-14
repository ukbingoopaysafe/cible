<?php

namespace App\Models;

use App\Models\Concerns\HasContactPhoneNumbers;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ResaleBroker extends Model
{
    use HasContactPhoneNumbers;

    protected $fillable = ['name', 'nationality', 'dealing_method'];

    public function requests(): HasMany
    {
        return $this->hasMany(ResaleRequest::class, 'broker_id');
    }
}
