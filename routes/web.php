<?php

use App\Http\Controllers\BookingController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\FieldController;
use App\Http\Controllers\PriceRateController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('bookings.index');
});

Route::get('bookings/calculate-price', [BookingController::class, 'calculatePrice'])->name('bookings.calculate');
Route::get('bookings/events', [BookingController::class, 'events'])->name('bookings.events');
Route::resource('customers', CustomerController::class);
Route::resource('fields', FieldController::class);
Route::resource('bookings', BookingController::class);
Route::patch('bookings/{booking}/status', [BookingController::class, 'updateStatus'])->name('bookings.status');
Route::resource('price-rates', PriceRateController::class);
