<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\CarBookingController;

Route::get('/available-cars', [CarBookingController::class, 'getAvailableCars']);
