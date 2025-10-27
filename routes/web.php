<?php

use Illuminate\Support\Facades\Route;

// Route::get('/', function () {
//     return view('welcome');
// });


use App\Http\Controllers\{
    DashboardController,
    PlotController,
    BookingController,
    PaymentController,
    ReportController
};

Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
Route::get('/dashboard/bookings', [DashboardController::class,'recentBookings'])->name('dashboard.bookings');


// Resource-style routes
Route::resource('plots', PlotController::class);
Route::resource('bookings', BookingController::class);
Route::resource('payments', PaymentController::class);
Route::resource('reports', ReportController::class);
