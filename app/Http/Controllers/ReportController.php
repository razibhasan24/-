<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\{Plot, Booking, Payment};

class ReportController extends Controller
{
  public function index()
{
    // Counts
    $blocks_count = Plot::count();           // মোট ব্লক
    $plots_count = Plot::count();            // মোট প্লট (যদি ব্লক != plot হয়, adjust করুন)
    $bookings_count = Booking::count();      // মোট বুকিং
    $payments_count = Payment::count();      // মোট payment record

    // Recent bookings
    $recent_bookings = Booking::with('plot')->latest()->take(5)->get();

    return view('pages.reports.index', compact(
        'blocks_count', 
        'plots_count', 
        'bookings_count', 
        'payments_count', 
        'recent_bookings'
    ));
}

}
