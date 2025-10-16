<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ServicePricingRule extends Model
{
    use HasFactory;

    protected $fillable = [
        'service_id',
        'tier',
        'currency',
        'price_minor',
        'tax_rate',
        'date_start',
        'date_end',
        'days_of_week_json',
        'location_pair_json',
        'priority',
        'active',
    ];

    protected $casts = [
        'date_start' => 'date',
        'date_end' => 'date',
        'days_of_week_json' => 'array',
        'location_pair_json' => 'array',
        'active' => 'boolean',
    ];

    public function service()
    {
        return $this->belongsTo(Service::class);
    }
}
