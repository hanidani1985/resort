<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ServiceBooking extends Model
{
    use HasFactory;

    protected $fillable = [
        'customer_id',
        'service_id',
        'session_id',
        'site_id',
        'status',
        'linked_reservation_id',
        'total_minor',
        'currency',
        'notes',
    ];

    protected $casts = [
        'total_minor' => 'integer',
    ];

    public function site()
    {
        return $this->belongsTo(Site::class);
    }

    public function service()
    {
        return $this->belongsTo(Service::class);
    }

    public function session()
    {
        return $this->belongsTo(ServiceSession::class, 'session_id');
    }

    public function invoices()
    {
        return $this->hasMany(Invoice::class, 'booking_id');
    }

    public function voucher()
    {
        return $this->hasOne(Voucher::class, 'booking_id');
    }

    public function contract()
    {
        return $this->hasOne(Contract::class, 'booking_id');
    }
}
