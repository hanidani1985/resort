<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Location extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'slug',
        'type',
        'lat',
        'lng',
        'area',
        'description',
        'photos_json',
    ];

    protected $casts = [
        'lat' => 'float',
        'lng' => 'float',
        'photos_json' => 'array',
    ];

    public function startingServices()
    {
        return $this->hasMany(Service::class, 'start_location_id');
    }

    public function endingServices()
    {
        return $this->hasMany(Service::class, 'end_location_id');
    }
}
