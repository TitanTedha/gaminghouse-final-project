<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Addon extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'description',
        'price',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
        ];
    }

    // Relasi Many-to-Many ke Booking lewat tabel pivot booking_addon
    public function bookings(): BelongsToMany
    {
        return $this->belongsToMany(Booking::class, 'booking_addon')
                    ->withPivot(['quantity', 'price_at_booking'])
                    ->withTimestamps();
    }
}