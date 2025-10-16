<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ServiceSession extends Model
{
    use HasFactory;

    protected $fillable = [
        'service_id',
        'starts_at',
        'ends_at',
        'capacity',
        'booked',
        'status',
        'meta_json',
    ];

    protected $casts = [
        'starts_at' => 'datetime',
        'ends_at' => 'datetime',
        'meta_json' => 'array',
    ];

    public function service()
    {
        return $this->belongsTo(Service::class);
    }

    public function bookings()
    {
        return $this->hasMany(ServiceBooking::class, 'session_id');
    }
}
