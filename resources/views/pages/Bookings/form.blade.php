@php $isEdit = isset($booking); @endphp

<form action="{{ $isEdit ? route('bookings.update', $booking->id) : route('bookings.store') }}" method="POST" class="bg-white p-6 rounded shadow">
    @csrf
    @if($isEdit) @method('PUT') @endif

    <div class="mb-4">
        <label for="plot_id" class="block font-semibold mb-1">Plot</label>
        <select name="plot_id" id="plot_id" class="w-full border rounded p-2">
            <option value="">Select Plot</option>
            @foreach($plots as $plot)
                <option value="{{ $plot->id }}" {{ old('plot_id', $isEdit ? $booking->plot_id : '') == $plot->id ? 'selected' : '' }}>
                    {{ $plot->plot_number }} ({{ $plot->block->name }})
                </option>
            @endforeach
        </select>
    </div>

    <div class="mb-4">
        <label class="block font-semibold mb-1">Customer Name</label>
        <input type="text" name="customer_name" class="w-full border rounded p-2" value="{{ old('customer_name', $isEdit ? $booking->customer_name : '') }}" required>
    </div>

    <div class="mb-4">
        <label class="block font-semibold mb-1">Phone</label>
        <input type="text" name="phone" class="w-full border rounded p-2" value="{{ old('phone', $isEdit ? $booking->phone : '') }}" required>
    </div>

    <div class="mb-4">
        <label class="block font-semibold mb-1">Email</label>
        <input type="email" name="email" class="w-full border rounded p-2" value="{{ old('email', $isEdit ? $booking->email : '') }}">
    </div>

    <div class="mb-4">
        <label class="block font-semibold mb-1">Amount</label>
        <input type="number" name="amount" class="w-full border rounded p-2" value="{{ old('amount', $isEdit ? $booking->amount : '') }}" required>
    </div>

    <div class="mb-4">
        <label class="block font-semibold mb-1">Paid</label>
        <input type="number" name="paid" class="w-full border rounded p-2" value="{{ old('paid', $isEdit ? $booking->paid : '') }}">
    </div>

    <div class="mb-4">
        <label class="block font-semibold mb-1">Status</label>
        <select name="status" class="w-full border rounded p-2">
            <option value="pending" {{ old('status', $isEdit ? $booking->status : '') == 'pending' ? 'selected' : '' }}>Pending</option>
            <option value="confirmed" {{ old('status', $isEdit ? $booking->status : '') == 'confirmed' ? 'selected' : '' }}>Confirmed</option>
            <option value="cancelled" {{ old('status', $isEdit ? $booking->status : '') == 'cancelled' ? 'selected' : '' }}>Cancelled</option>
        </select>
    </div>

    <div class="mb-4">
        <label class="block font-semibold mb-1">Booking Date</label>
        <input type="date" name="booking_date" class="w-full border rounded p-2" value="{{ old('booking_date', $isEdit ? $booking->booking_date->format('Y-m-d') : '') }}">
    </div>

    <button type="submit" class="bg-blue-500 text-white px-4 py-2 rounded hover:bg-blue-600">{{ $isEdit ? 'Update' : 'Create' }}</button>
    <a href="{{ route('bookings.index') }}" class="ml-2 text-gray-600 hover:underline">Cancel</a>
</form>
