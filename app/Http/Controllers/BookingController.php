<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\{Booking, Plot};

class BookingController extends Controller
{
    // Booking list
    public function index()
    {
        $bookings = Booking::with('plot')->get();
        return view('pages.bookings.index', compact('bookings'));
    }

    // Show create form
    public function create()
    {
        $plots = Plot::where('status', 'available')->get(); 
        return view('pages.bookings.create', compact('plots'));
    }

    // Store new booking
    public function store(Request $request)
    {
        $request->validate([
            'plot_id' => 'required|exists:plots,id',
            'customer_name' => 'required|string',
            'phone' => 'required|string',
            'amount' => 'required|numeric',
            'paid' => 'nullable|numeric',
            'status' => 'required|string',
        ]);

        Booking::create($request->all());
        return redirect()->route('bookings.index')->with('success', 'Booking added successfully');
    }

    // Show single booking
    public function show($id)
    {
        $booking = Booking::with('plot')->findOrFail($id);
        return view('pages.bookings.show', compact('booking'));
    }

    // Show edit form
    public function edit($id)
    {
        $booking = Booking::findOrFail($id);
        $plots = Plot::where('status', 'available')->orWhere('id', $booking->plot_id)->get();
        return view('pages.bookings.edit', compact('booking', 'plots'));
    }

    // Update booking
    public function update(Request $request, $id)
    {
        $request->validate([
            'plot_id' => 'required|exists:plots,id',
            'customer_name' => 'required|string',
            'phone' => 'required|string',
            'amount' => 'required|numeric',
            'paid' => 'nullable|numeric',
            'status' => 'required|string',
        ]);

        $booking = Booking::findOrFail($id);
        $booking->update($request->all());
        return redirect()->route('bookings.index')->with('success', 'Booking updated successfully');
    }

    // Delete booking
    public function destroy($id)
    {
        Booking::findOrFail($id)->delete();
        return redirect()->route('bookings.index')->with('success', 'Booking deleted successfully');
    }
}
