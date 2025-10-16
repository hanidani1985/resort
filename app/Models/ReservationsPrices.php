<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ReservationsPrices extends Model
{
    protected $table = 'reservations_prices';
    protected $fillable = [
        'reservation_id', 'resort_id', 'price', 'tax', 'chanel_comission', 'managment_comission', 'owner_profit', 'payed'
    ];
    public function reservation()
    {
        return $this->hasOne(Reservations::class, 'id', 'reservation_id');
    }
}
