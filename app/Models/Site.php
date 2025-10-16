<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Site extends Model
{
    use HasFactory;

    protected $fillable = [
        'host',
        'name',
        'theme',
        'settings_json',
        'is_active',
    ];

    protected $casts = [
        'settings_json' => 'array',
        'is_active' => 'boolean',
    ];
}
