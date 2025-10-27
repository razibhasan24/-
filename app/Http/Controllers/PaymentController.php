<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Payment;

class PaymentController extends Controller
{
    public function index()
    {
        $payments = Payment::with('booking.plot')->get();
        return view('pages.payments.index', compact('payments'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'booking_id' => 'required|exists:bookings,id',
            'amount' => 'required|numeric',
            'payment_date' => 'required|date',
            'method' => 'required|string'
        ]);

        Payment::create($request->all());
        return redirect()->back()->with('success', 'Payment added successfully');
    }

    public function show($id)
    {
        $payment = Payment::with('booking.plot')->findOrFail($id);
        return view('pages.payments.show', compact('payment'));
    }

    public function update(Request $request, $id)
    {
        $payment = Payment::findOrFail($id);
        $payment->update($request->all());
        return redirect()->back()->with('success', 'Payment updated successfully');
    }

    public function destroy($id)
    {
        Payment::findOrFail($id)->delete();
        return redirect()->back()->with('success', 'Payment deleted successfully');
    }
}
