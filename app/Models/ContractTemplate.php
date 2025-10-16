<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ContractTemplate extends Model
{
    use HasFactory;

    protected $fillable = [
        'scope',
        'service_id',
        'site_id',
        'name',
        'body_md',
        'variables_json',
        'status',
    ];

    protected $casts = [
        'variables_json' => 'array',
    ];

    public function service()
    {
        return $this->belongsTo(Service::class);
    }

    public function site()
    {
        return $this->belongsTo(Site::class);
    }

    public function contracts()
    {
        return $this->hasMany(Contract::class, 'template_id');
    }
}
