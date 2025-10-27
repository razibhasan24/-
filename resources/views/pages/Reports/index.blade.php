@extends('layouts.app')
@section('title', 'Reports')

@section('content')
<h2 class="text-xl font-bold mb-4">Reports</h2>

<div class="grid grid-cols-1 md:grid-cols-3 gap-6">
    <div class="bg-white p-4 rounded shadow">
        <h3 class="font-semibold mb-2">Total Blocks</h3>
        <p class="text-2xl">{{ $blocks_count }}</p>
    </div>
    <div class="bg-white p-4 rounded shadow">
        <h3 class="font-semibold mb-2">Total Plots</h3>
        <p class="text-2xl">{{ $plots_count }}</p>
    </div>
    <div class="bg-white p-4 rounded shadow">
        <h3 class="font-semibold mb-2">Total Bookings</h3>
        <p class="text-2xl">{{ $bookings_count }}</p>
    </div>
    <div class="bg-white p-4 rounded shadow">
        <h3 class="font-semibold mb-2">Total Payments</h3>
        <p class="text-2xl">{{ $payments_count }}</p>
    </div>
</div>

<h3 class="mt-6 text-lg font-semibold">Recent Bookings</h3>
<table class="w-full bg-white mt-2 rounded shadow">
    <thead class="bg-gray-200">
        <tr>
            <th class="px-2 py-1 border">ID</th>
            <th class="px-2 py-1 border">Customer</th>
            <th class="px-2 py-1 border">Plot</th>
            <th class="px-2 py-1 border">Amount</th>
            <th class="px-2 py-1 border">Status</th>
        </tr>
    </thead>
    <tbody>
        @foreach($recent_bookings as $booking)
        <tr class="text-center border-b">
            <td class="px-2 py-1">{{ $booking->id }}</td>
            <td class="px-2 py-1">{{ $booking->customer_name }}</td>
            <td class="px-2 py-1">{{ $booking->plot->plot_number }}</td>
            <td class="px-2 py-1">{{ $booking->amount }}</td>
            <td class="px-2 py-1">{{ ucfirst($booking->status) }}</td>
        </tr>
        @endforeach
    </tbody>
</table>
@endsection
