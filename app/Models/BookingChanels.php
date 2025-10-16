<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BookingChanels extends Model
{
    protected $table = 'booking_chanels';
    protected $fillable = ['name', 'comission', 'auto_collect', 'color'];
}