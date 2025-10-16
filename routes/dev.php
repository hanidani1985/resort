<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Developer\DevResortsController;

Route::prefix('dev')->group(function(){
    /* Resorts */
    Route::get('create-data-rows', [DevResortsController::class, 'createDataRows']);
});
