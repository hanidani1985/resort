<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Front\HousesController;

Route::get('houses/{url}', [HousesController::class, 'getHousePage'])->name('front.houses.get');


