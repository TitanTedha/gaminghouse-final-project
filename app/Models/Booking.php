<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Booking extends Model
{
    use HasFactory;

    protected $fillable = [
        'booking_code',
        'user_id',
        'station_id',
        'start_time',
        'end_time',
        'duration_hours',
        'total_price',
        'payment_proof',
        'notes',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'start_time' => 'datetime',
            'end_time' => 'datetime',
        ];
    }

    // Relasi: Booking dibuat oleh satu User
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    // Relasi: Booking memesan satu Station
    public function station(): BelongsTo
    {
        return $this->belongsTo(Station::class);
    }

    // Relasi Many-to-Many: Satu booking bisa memilih banyak Add-ons
    public function addons(): BelongsToMany
    {
        return $this->belongsToMany(Addon::class, 'booking_addon')
                    ->withPivot(['quantity', 'price_at_booking'])
                    ->withTimestamps();
    }
}