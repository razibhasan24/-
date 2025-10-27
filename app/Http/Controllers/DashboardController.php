<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Booking;
use App\Models\Plot;

class DashboardController extends Controller
{
    public function index()
    {
        // Recent 5 bookings
        $recentBookings = Booking::with('plot')->latest()->take(5)->get();

        // Statistics
        $totalBookings = Booking::count();
        $activeBookings = Booking::where('status', 'active')->count();
        $totalRevenue = Booking::sum('paid');
        $availablePlots = Plot::where('status', 'available')->count();

        // Chart data (example)
        $salesData = [
            'months' => ['Jan','Feb','Mar','Apr','May','Jun'],
            'values' => [12,19,15,25,22,30],
        ];

        $revenueData = [
            'months' => ['Jan','Feb','Mar','Apr','May','Jun'],
            'values' => [2400000,3200000,2800000,4100000,3800000,5200000],
        ];

        return view('pages.dashboard.index', compact(
            'recentBookings',
            'totalBookings',
            'activeBookings',
            'totalRevenue',
            'availablePlots',
            'salesData',
            'revenueData'
        ));
    }
}
