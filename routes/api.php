
<?php


use App\Http\Controllers\Api\PlotController;
use App\Http\Controllers\Api\BookingController;
use App\Http\Controllers\Api\PaymentController;

Route::apiResource('plots', PlotController::class);
Route::apiResource('bookings', BookingController::class);
Route::apiResource('payments', PaymentController::class);
route::apiResource('reports', ReportController::class); 
