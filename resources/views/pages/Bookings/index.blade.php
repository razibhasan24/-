@extends('layouts.app')
@section('title', 'Bookings')

@section('content')
<div class="flex justify-between mb-4">
    <h2 class="text-xl font-bold">Bookings</h2>
    <a href="{{ route('bookings.create') }}" class="bg-blue-500 text-white px-4 py-2 rounded hover:bg-blue-600">Add Booking</a>
</div>

<table class="min-w-full bg-white rounded shadow">
    <thead>
        <tr class="bg-gray-200 text-gray-700">
            <th class="px-4 py-2 border">ID</th>
            <th class="px-4 py-2 border">Plot</th>
            <th class="px-4 py-2 border">Customer</th>
            <th class="px-4 py-2 border">Phone</th>
            <th class="px-4 py-2 border">Email</th>
            <th class="px-4 py-2 border">Amount</th>
            <th class="px-4 py-2 border">Paid</th>
            <th class="px-4 py-2 border">Status</th>
            <th class="px-4 py-2 border">Actions</th>
        </tr>
    </thead>
    <tbody>
        @foreach($bookings as $booking)
        <tr class="text-center border-b">
            <td class="px-4 py-2">{{ $booking->id }}</td>
            <td class="px-4 py-2">{{ $booking->plot->plot_number }}</td>
            <td class="px-4 py-2">{{ $booking->customer_name }}</td>
            <td class="px-4 py-2">{{ $booking->phone }}</td>
            <td class="px-4 py-2">{{ $booking->email }}</td>
            <td class="px-4 py-2">{{ $booking->amount }}</td>
            <td class="px-4 py-2">{{ $booking->paid }}</td>
            <td class="px-4 py-2">{{ ucfirst($booking->status) }}</td>
            <td class="px-4 py-2 space-x-1">
                <a href="{{ route('bookings.show', $booking->id) }}" class="bg-green-500 text-white px-2 py-1 rounded hover:bg-green-600">View</a>
                <a href="{{ route('bookings.edit', $booking->id) }}" class="bg-yellow-500 text-white px-2 py-1 rounded hover:bg-yellow-600">Edit</a>
                <form action="{{ route('bookings.destroy', $booking->id) }}" method="POST" class="inline-block" onsubmit="return confirm('Are you sure?');">
                    @csrf @method('DELETE')
                    <button class="bg-red-500 text-white px-2 py-1 rounded hover:bg-red-600">Delete</button>
                </form>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>
@endsection
