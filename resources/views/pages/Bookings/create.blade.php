@extends('layouts.app')

@section('title', 'Create Booking')

@section('content')
<h2 class="text-xl font-bold mb-4">Create Booking</h2>

@if ($errors->any())
<div class="bg-red-100 text-red-700 p-3 rounded mb-4">
    <ul>
        @foreach ($errors->all() as $error)
            <li>{{ $error }}</li>
        @endforeach
    </ul>
</div>
@endif

@if (session('success'))
<div class="bg-green-100 text-green-700 p-3 rounded mb-4">
    {{ session('success') }}
</div>
@endif

<form action="{{ route('bookings.store') }}" method="POST" class="space-y-4 bg-white p-6 rounded shadow">
    @csrf

    <div>
        <label for="plot_id" class="block font-medium">Select Plot:</label>
        <select name="plot_id" id="plot_id" class="border rounded w-full p-2">
            <option value="">-- Select Plot --</option>
            @foreach($plots as $plot)
                <option value="{{ $plot->id }}">{{ $plot->plot_number }} ({{ $plot->size }} sqft)</option>
            @endforeach
        </select>
    </div>

    <div>
        <label for="customer_name" class="block font-medium">Customer Name:</label>
        <input type="text" name="customer_name" id="customer_name" class="border rounded w-full p-2" value="{{ old('customer_name') }}">
    </div>

    <div>
        <label for="phone" class="block font-medium">Phone:</label>
        <input type="text" name="phone" id="phone" class="border rounded w-full p-2" value="{{ old('phone') }}">
    </div>

    <div>
        <label for="amount" class="block font-medium">Amount:</label>
        <input type="number" name="amount" id="amount" class="border rounded w-full p-2" value="{{ old('amount') }}">
    </div>

    <div>
        <label for="paid" class="block font-medium">Paid (optional):</label>
        <input type="number" name="paid" id="paid" class="border rounded w-full p-2" value="{{ old('paid') }}">
    </div>

    <div>
        <label for="status" class="block font-medium">Status:</label>
        <select name="status" id="status" class="border rounded w-full p-2">
            <option value="active" {{ old('status') == 'active' ? 'selected' : '' }}>Active</option>
            <option value="completed" {{ old('status') == 'completed' ? 'selected' : '' }}>Completed</option>
        </select>
    </div>

    <div>
        <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded">Create Booking</button>
        <a href="{{ route('bookings.index') }}" class="ml-2 text-gray-600">Back</a>
    </div>
</form>
@endsection
