<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Dashboard\HomeController;
use App\Http\Controllers\Dashboard\UserController;
use App\Http\Controllers\Dashboard\RolesController;
use App\Http\Controllers\Dashboard\ResortsController;
use App\Http\Controllers\Dashboard\HouseDataController;
use App\Http\Controllers\Dashboard\ResortsDataController;
use App\Http\Controllers\Dashboard\PermissionsController;
use App\Http\Controllers\Dashboard\ReservationsController;
use App\Http\Controllers\Dashboard\BookingChanelsController;
use App\Http\Controllers\Dashboard\ReservationsCheckOutController;
use App\Http\Controllers\Dashboard\ServicesController;
use App\Http\Controllers\Dashboard\ServiceBookingsController;
use App\Http\Controllers\Dashboard\VouchersController;
use App\Http\Controllers\Dashboard\ContractsController;
use App\Http\Controllers\Dashboard\LocationsController;
use App\Http\Controllers\Dashboard\ContractTemplateController;
use App\Http\Controllers\Dashboard\CalendarController;
use App\Http\Controllers\Dashboard\UnifiedBookingsController;

Route::get('/', function () {
    return redirect()->route('login');
});

/** Dashboard routes **/
Route::prefix('dashboard')->middleware(['auth', 'verified'])->group(function(){
    Route::get('/', [HomeController::class, 'index'])->name('dashboard');

    /** Role settings **/
    Route::resource('roles', RolesController::class);
    Route::get('roles/{id}/warning', [RolesController::class, 'destroyWarning'])->name('roles.warning');

    /** Permission settings **/
    Route::resource('permissions', PermissionsController::class)->except(['show']);
    Route::get('permissions/{id}/warning', [PermissionsController::class, 'destroyWarning'])->name('permissions.warning');

    /** Users **/
    Route::resource('users', UserController::class)->except(['show']);
    Route::get('users/{id}/warning', [UserController::class, 'destroyWarning'])->name('users.warning');

    /** Resorts **/
    Route::resource('houses', ResortsController::class)->except(['show']);
    Route::get('houses/{id}/warning', [ResortsController::class, 'destroyWarning'])->name('houses.warning');

    /** Houses data sheets **/
    Route::resource('housedata', HouseDataController::class)->only(['edit', 'update']);

    /** Booking chanels **/
    Route::resource('booking-chanels', BookingChanelsController::class)->except(['show']);
    Route::get('booking-chanels/{id}/warning', [BookingChanelsController::class, 'destroyWarning'])->name('booking-chanels.warning');

    /** Services **/
    Route::resource('services', ServicesController::class)->except(['show']);

    /** Service bookings **/
    Route::post('service-bookings', [ServiceBookingsController::class, 'store'])->name('service-bookings.store');
    Route::get('service-bookings/{booking}', [ServiceBookingsController::class, 'show'])->name('service-bookings.show');
    Route::post('service-bookings/{booking}/mark-paid', [ServiceBookingsController::class, 'markPaid'])->name('service-bookings.mark-paid');

    /** Vouchers **/
    Route::get('vouchers', [VouchersController::class, 'index'])->name('vouchers.index');
    Route::post('vouchers/{booking}/issue', [VouchersController::class, 'issue'])->name('vouchers.issue');
    Route::get('vouchers/verify', [VouchersController::class, 'verify'])->name('vouchers.verify');
    Route::post('vouchers/redeem', [VouchersController::class, 'redeem'])->name('vouchers.redeem');

    /** Contracts **/
    Route::resource('contract-templates', ContractTemplateController::class)->except(['show']);
    Route::post('contracts/{booking}/generate', [ContractsController::class, 'generate'])->name('contracts.generate');
    Route::post('contracts/{contract}/sign', [ContractsController::class, 'sign'])->name('contracts.sign');

    /** Locations **/
    Route::resource('locations', LocationsController::class)->except(['show']);

    /** Unified bookings **/
    Route::get('bookings', [UnifiedBookingsController::class, 'index'])->name('bookings.index');

    /** Reservations **/
    Route::get('reservations/{id}', [ReservationsController::class, 'index'])->name('reservations.index');
    Route::get('reservations/list/{id}', [ReservationsController::class, 'indexList'])->name('reservations.index-list');
    Route::get('reservations/create/{id}', [ReservationsController::class, 'create'])->name('reservations.create');
    Route::post('reservations/store', [ReservationsController::class, 'store'])->name('reservations.store');
    Route::get('reservations/edit/{id}', [ReservationsController::class, 'edit'])->name('reservations.edit');
    Route::put('reservations/update/{id}', [ReservationsController::class, 'update'])->name('reservations.update');
    Route::get('reservations/{id}/warning', [ReservationsController::class, 'destroyWarning'])->name('reservations.warning');
    Route::delete('reservations/destroy/{id}', [ReservationsController::class, 'destroy'])->name('reservations.destroy');

    /** Reservations check out **/
    Route::get('reservationscheckout/create/{id}', [ReservationsCheckOutController::class, 'create'])->name('reservations.checkout.create');
    Route::post('reservationscheckout/store/', [ReservationsCheckOutController::class, 'store'])->name('reservations.checkout.store');
    Route::get('reservationscheckout/edit/{id}', [ReservationsCheckOutController::class, 'edit'])->name('reservations.checkout.edit');
    Route::put('reservationscheckout/update/{id}', [ReservationsCheckOutController::class, 'update'])->name('reservations.checkout.update');
    Route::get('reservationscheckout/{id}/warning', [ReservationsCheckOutController::class, 'destroyWarning'])->name('reservations.checkout.warning');
    Route::delete('reservationscheckout/destroy/{id}', [ReservationsCheckOutController::class, 'destroy'])->name('reservations.checkout.destroy');

    /** ResortData **/
    Route::get('resortdata/{id}', [ResortsDataController::class, 'getResortData'])->name('resortdata.show');
    Route::get('resortdata/create/{id}', [ResortsDataController::class, 'createExpense'])->name('resortdata.create');
    Route::post('resortdata/store', [ResortsDataController::class, 'store'])->name('resortdata.store');
    Route::get('resortdata/edit/{id}', [ResortsDataController::class, 'edit'])->name('resortdata.edit');
    Route::put('resortdata/update/{id}', [ResortsDataController::class, 'update'])->name('resortdata.update');
    Route::get('resortdata/{id}/warning', [ResortsDataController::class, 'destroyWarning'])->name('resortdata.warning');
    Route::delete('resortdata/destroy/{id}', [ResortsDataController::class, 'destroy'])->name('resortdata.destroy');

    /** AJAX Dashboard routes **/
    Route::prefix('ajax')->group(function(){
        Route::post('theme-change', [UserController::class, 'changeAdminTheme']);
        Route::get('pass-change', [UserController::class, 'getPasswordChange'])->name('get-password-change');
        Route::get('calendar/get-events', [ReservationsController::class, 'getEvents']);
        Route::get('calendar/set-event-with-date', [ReservationsController::class, 'createWithDate']);
        Route::get('calendar/get-event', [ReservationsController::class, 'getEvent']);
        Route::get('calendar/unified-events', [CalendarController::class, 'events']);
        Route::post('get-reservation-checkout-incomerow', [ReservationsCheckOutController::class, 'getIncomeRow']);

        Route::post('reservations/update-dates', [ReservationsController::class, 'updateDatesAjax']);
        Route::post('service-sessions/update', [ServiceBookingsController::class, 'updateSessionDates']);
        Route::get('service-bookings/{booking}', [ServiceBookingsController::class, 'showModal']);

        Route::post('housedata/img-upload', [HouseDataController::class, 'imgUpload']);
        Route::post('housedata/img-delete', [HouseDataController::class, 'imgDelete']);
    });
});
/** Front routes **/
require __DIR__.'/front.php';

/** Auth routes **/
require __DIR__.'/auth.php';

/** Developer routes **/
//require __DIR__.'/dev.php';
