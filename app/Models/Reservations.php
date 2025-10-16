<?php

namespace App\Models;

use App\Models\Resorts;
use App\Models\BookingChanels;
use App\Models\ReservationsPrices;
use Illuminate\Database\Eloquent\Model;

class Reservations extends Model
{
    protected $table = 'reservations';

    protected $fillable = [
        'resort_id', 'start_date', 'end_date', 'chanel_id', 'price', 'persons', 'description', 'status', 'is_checkout'
    ];

    public function resort()
    {
        return $this->hasOne(Resorts::class, 'id', 'resort_id');
    }

    public function chanel()
    {
        return $this->hasOne(BookingChanels::class, 'id', 'chanel_id');
    }

    public function prices()
    {
        return $this->hasOne(ReservationsPrices::class, 'reservation_id', 'id');
    }

    public function incomes()
    {
        return $this->hasOne( ReservationCheckOutIncomes::class, 'reservation_id', 'id');
    }
}
