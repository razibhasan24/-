<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Payment;
use App\Models\Booking;
use Illuminate\Http\Request;

class PaymentController extends Controller
{
    // ✅ সমস্ত পেমেন্ট তালিকা
    public function index()
    {
        $payments = Payment::with('booking.plot')->orderBy('id', 'desc')->get();

        return response()->json([
            'success' => true,
            'message' => 'All payments fetched successfully',
            'data' => $payments
        ]);
    }

    // ✅ নতুন পেমেন্ট তৈরি
    public function store(Request $request)
    {
        $request->validate([
            'booking_id' => 'required|exists:bookings,id',
            'amount' => 'required|numeric',
            'payment_date' => 'required|date',
            'method' => 'nullable|string'
        ]);

        $payment = Payment::create($request->all());

        // মোট পরিশোধ আপডেট
        $booking = Booking::find($request->booking_id);
        $booking->paid += $request->amount;
        $booking->save();

        return response()->json([
            'success' => true,
            'message' => 'Payment added successfully',
            'data' => $payment
        ], 201);
    }

    // ✅ একক পেমেন্ট দেখানো
    public function show($id)
    {
        $payment = Payment::with('booking.plot')->findOrFail($id);
        return response()->json(['success' => true, 'data' => $payment]);
    }

    // ✅ পেমেন্ট আপডেট
    public function update(Request $request, $id)
    {
        $payment = Payment::findOrFail($id);
        $payment->update($request->all());

        return response()->json([
            'success' => true,
            'message' => 'Payment updated successfully',
            'data' => $payment
        ]);
    }

    // ✅ পেমেন্ট মুছে ফেলা
    public function destroy($id)
    {
        Payment::findOrFail($id)->delete();

        return response()->json([
            'success' => true,
            'message' => 'Payment deleted successfully'
        ]);
    }
}
