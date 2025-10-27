<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Plot;
use Illuminate\Http\Request;

class BookingController extends Controller
{
    // ✅ সমস্ত বুকিং তালিকা
    public function index()
    {
        $bookings = Booking::with('plot.block', 'payments')->orderBy('id', 'desc')->get();

        return response()->json([
            'success' => true,
            'message' => 'All bookings fetched successfully',
            'data' => $bookings
        ]);
    }

    // ✅ নতুন বুকিং তৈরি
    public function store(Request $request)
    {
        $request->validate([
            'plot_id' => 'required|exists:plots,id',
            'customer_name' => 'required|string',
            'phone' => 'required|string',
            'amount' => 'required|numeric',
            'paid' => 'nullable|numeric',
            'installments' => 'nullable|integer',
            'status' => 'required|in:active,pending,completed',
        ]);

        $booking = Booking::create($request->all());

        // বুকিং হলে প্লটের স্ট্যাটাস আপডেট
        $plot = Plot::find($booking->plot_id);
        $plot->update(['status' => 'sold']);

        return response()->json([
            'success' => true,
            'message' => 'Booking created successfully',
            'data' => $booking
        ], 201);
    }

    // ✅ একক বুকিং প্রদর্শন
    public function show($id)
    {
        $booking = Booking::with('plot.block', 'payments')->findOrFail($id);
        return response()->json(['success' => true, 'data' => $booking]);
    }

    // ✅ বুকিং আপডেট
    public function update(Request $request, $id)
    {
        $booking = Booking::findOrFail($id);
        $booking->update($request->all());

        return response()->json([
            'success' => true,
            'message' => 'Booking updated successfully',
            'data' => $booking
        ]);
    }

    // ✅ বুকিং মুছে ফেলা
    public function destroy($id)
    {
        Booking::findOrFail($id)->delete();

        return response()->json([
            'success' => true,
            'message' => 'Booking deleted successfully'
        ]);
    }
}
