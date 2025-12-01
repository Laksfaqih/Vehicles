<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Booking extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'booking_number',
        'admin_id',
        'vehicle_id',
        'driver_id',
        'purpose',
        'start_datetime',
        'end_datetime',
        'destination',
        'status',
        'current_approval_level',
        'required_approval_levels',
        'approved_at',
        'notes',
    ];

    protected function casts(): array
    {
        return [
            'start_datetime' => 'datetime',
            'end_datetime' => 'datetime',
            'approved_at' => 'datetime',
            'current_approval_level' => 'integer',
            'required_approval_levels' => 'integer',
        ];
    }

    // Relationships
    public function admin()
    {
        return $this->belongsTo(User::class, 'admin_id');
    }

    public function vehicle()
    {
        return $this->belongsTo(Vehicle::class);
    }

    public function driver()
    {
        return $this->belongsTo(Driver::class);
    }

    public function approvals()
    {
        return $this->hasMany(BookingApproval::class);
    }

    // Helper methods
    public function isPending()
    {
        return $this->status === 'pending';
    }

    public function isApproved()
    {
        return $this->status === 'approved';
    }

    public function isRejected()
    {
        return $this->status === 'rejected';
    }

    public function needsApproval()
    {
        return $this->current_approval_level < $this->required_approval_levels;
    }

    public function getCurrentApprovalLevel()
    {
        return $this->current_approval_level + 1;
    }

    public function getApprovalProgress()
    {
        if ($this->required_approval_levels == 0) return 0;
        return ($this->current_approval_level / $this->required_approval_levels) * 100;
    }
}
