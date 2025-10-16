<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Resorts extends Model
{
    protected $table;

    protected $fillable = ['name', 'url', 'owner_id', 'trashold', 'tax', 'comission', 'number', 'land_number', 'electric_m_number'];

    public function owner()
    {
        return $this->belongsTo(User::class, 'owner_id', 'id');
    }

    public function dataSheet()
    {
        return $this->hasOne(HouseDataSheets::class, 'house_id', 'id');
    }
}
