@extends('layouts.app')
@section('title', 'Payments')

@section('content')
<div class="flex justify-between mb-4">
    <h2 class="text-xl font-bold">Payments</h2>
    <a href="{{ route('payments.create') }}" class="bg-blue-500 text-white px-4 py-2 rounded hover:bg-blue-600">Add Payment</a>
</div>

<table class="min-w-full bg-white rounded shadow">
    <thead>
        <tr class="bg-gray-200 text-gray-700">
            <th class="px-4 py-2 border">ID</th>
            <th class="px-4 py-2 border">Booking</th>
            <th class="px-4 py-2 border">Customer</th>
            <th class="px-4 py-2 border">Amount</th>
            <th class="px-4 py-2 border">Date</th>
            <th class="px-4 py-2 border">Method</th>
            <th class="px-4 py-2 border">Actions</th>
        </tr>
    </thead>
    <tbody>
        @foreach($payments as $payment)
        <tr class="text-center border-b">
            <td class="px-4 py-2">{{ $payment->id }}</td>
            <td class="px-4 py-2">{{ $payment->booking->plot->plot_number }}</td>
            <td class="px-4 py-2">{{ $payment->booking->customer_name }}</td>
            <td class="px-4 py-2">{{ $payment->amount }}</td>
            <td class="px-4 py-2">{{ \Carbon\Carbon::parse($payment->created_at)->format('d M, Y') }}</td>
            <td class="px-4 py-2">{{ ucfirst($payment->method) }}</td>
            <td class="px-4 py-2 space-x-1">
                <a href="{{ route('payments.show', $payment->id) }}" class="bg-green-500 text-white px-2 py-1 rounded hover:bg-green-600">View</a>
                <a href="{{ route('payments.edit', $payment->id) }}" class="bg-yellow-500 text-white px-2 py-1 rounded hover:bg-yellow-600">Edit</a>
                <form action="{{ route('payments.destroy', $payment->id) }}" method="POST" class="inline-block" onsubmit="return confirm('Are you sure?');">
                    @csrf @method('DELETE')
                    <button class="bg-red-500 text-white px-2 py-1 rounded hover:bg-red-600">Delete</button>
                </form>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>
@endsection
