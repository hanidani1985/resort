<?php

namespace App\Models;

use App\Models\Resorts;
use Illuminate\Database\Eloquent\Model;

class ReservationCheckOutIncomes extends Model
{
    protected $table = 'reservation_check_out_incomes';
    protected $fillable = ['reservation_id', 'resort_id', 'services'];
    protected $casts = ['services' => 'array'];

    public function resort()
    {
        return $this->hasOne(Resorts::class, 'id', 'resort_id');
    }

    public function reservation()
    {
        return $this->hasOne(Reservations::class, 'id', 'reservation_id');
    }
}


