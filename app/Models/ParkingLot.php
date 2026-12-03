<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['name', 'address', 'hourly_rate_cents', 'is_active'])]
class ParkingLot extends Model
{
    protected function casts(): array
    {
        return [
            'hourly_rate_cents' => 'integer',
            'is_active' => 'boolean',
        ];
    }

    public function spaces(): HasMany
    {
        return $this->hasMany(ParkingSpace::class);
    }

    public function activeSpaces(): HasMany
    {
        return $this->spaces()->where('status', 'active');
    }
}
