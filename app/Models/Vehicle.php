<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Vehicle extends Model
{
    use HasFactory;
    protected $fillable = [
        'name',
        'license_plate',
        'type',
        'ownership',
        'brand',
        'model',
        'year',
        'capacity',
        'status',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
            'year' => 'integer',
            'capacity' => 'integer',
        ];
    }

    // Relationships
    public function bookings()
    {
        return $this->hasMany(Booking::class);
    }

    // Scopes
    public function scopeAvailable($query)
    {
        return $query->where('status', 'available')->where('is_active', true);
    }

    public function scopePassenger($query)
    {
        return $query->where('type', 'passenger');
    }

    public function scopeCargo($query)
    {
        return $query->where('type', 'cargo');
    }
}
