<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable([
    'parking_space_id',
    'user_id',
    'reference',
    'qr_token',
    'qr_token_hash',
    'starts_at',
    'ends_at',
    'checked_in_at',
    'checked_out_at',
    'hourly_rate_cents',
    'estimated_total_cents',
    'total_cents',
    'status',
])]
class Reservation extends Model
{
    protected function casts(): array
    {
        return [
            'qr_token' => 'encrypted',
            'starts_at' => 'datetime',
            'ends_at' => 'datetime',
            'checked_in_at' => 'datetime',
            'checked_out_at' => 'datetime',
            'hourly_rate_cents' => 'integer',
            'estimated_total_cents' => 'integer',
            'total_cents' => 'integer',
        ];
    }

    public function parkingSpace(): BelongsTo
    {
        return $this->belongsTo(ParkingSpace::class);
    }

    public function driver(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
