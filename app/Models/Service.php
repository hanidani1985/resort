<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Service extends Model
{
    use HasFactory;
    use SoftDeletes;

    protected $fillable = [
        'site_id',
        'category',
        'name',
        'slug',
        'description',
        'images_json',
        'status',
        'default_duration_min',
        'capacity',
        'beds24_widget_url',
        'start_location_id',
        'end_location_id',
    ];

    protected $casts = [
        'images_json' => 'array',
    ];

    public function site()
    {
        return $this->belongsTo(Site::class);
    }

    public function pricingRules()
    {
        return $this->hasMany(ServicePricingRule::class);
    }

    public function sessions()
    {
        return $this->hasMany(ServiceSession::class);
    }

    public function bookings()
    {
        return $this->hasMany(ServiceBooking::class);
    }

    public function startLocation()
    {
        return $this->belongsTo(Location::class, 'start_location_id');
    }

    public function endLocation()
    {
        return $this->belongsTo(Location::class, 'end_location_id');
    }
}
