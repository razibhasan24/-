@extends('layouts.app')
@section('title', 'Booking Details')

@section('content')
<div class="bg-white p-6 rounded shadow">
    <h2 class="text-xl font-bold mb-4">Booking: {{ $booking->customer_name }}</h2>
    <p><strong>Plot:</strong> {{ $booking->plot->plot_number }} ({{ $booking->plot->block->name }})</p>
    <p><strong>Phone:</strong> {{ $booking->phone }}</p>
    <p><strong>Email:</strong> {{ $booking->email }}</p>
    <p><strong>Amount:</strong> {{ $booking->amount }}</p>
    <p><strong>Paid:</strong> {{ $booking->paid }}</p>
    <p><strong>Status:</strong> {{ ucfirst($booking->status) }}</p>
    <p><strong>Booking Date:</strong> {{ $booking->booking_date->format('d M Y') }}</p>

    <h4 class="mt-6 font-semibold">Payments</h4>
    <table class="w-full mt-2 border">
        <thead class="bg-gray-200">
            <tr>
                <th class="px-2 py-1 border">Amount</th>
                <th class="px-2 py-1 border">Date</th>
                <th class="px-2 py-1 border">Method</th>
            </tr>
        </thead>
        <tbody>
            @foreach($booking->payments as $payment)
            <tr class="text-center border-b">
                <td class="px-2 py-1">{{ $payment->amount }}</td>
                <td class="px-2 py-1">{{ $payment->payment_date->format('d M Y') }}</td>
                <td class="px-2 py-1">{{ ucfirst($payment->method) }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <a href="{{ route('bookings.index') }}" class="mt-4 inline-block text-blue-500 hover:underline">Back to Bookings</a>
</div>
@endsection
