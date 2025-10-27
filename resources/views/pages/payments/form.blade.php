@php $isEdit = isset($payment); @endphp

<form action="{{ $isEdit ? route('payments.update', $payment->id) : route('payments.store') }}" method="POST" class="bg-white p-6 rounded shadow">
    @csrf
    @if($isEdit) @method('PUT') @endif

    <div class="mb-4">
        <label for="booking_id" class="block font-semibold mb-1">Booking</label>
        <select name="booking_id" id="booking_id" class="w-full border rounded p-2">
            <option value="">Select Booking</option>
            @foreach($bookings as $booking)
                <option value="{{ $booking->id }}" {{ old('booking_id', $isEdit ? $payment->booking_id : '') == $booking->id ? 'selected' : '' }}>
                    {{ $booking->customer_name }} - {{ $booking->plot->plot_number }}
                </option>
            @endforeach
        </select>
    </div>

    <div class="mb-4">
        <label class="block font-semibold mb-1">Amount</label>
        <input type="number" name="amount" class="w-full border rounded p-2" value="{{ old('amount', $isEdit ? $payment->amount : '') }}" required>
    </div>

    <div class="mb-4">
        <label class="block font-semibold mb-1">Payment Date</label>
        <input type="date" name="payment_date" class="w-full border rounded p-2" value="{{ old('payment_date', $isEdit ? $payment->payment_date->format('Y-m-d') : '') }}">
    </div>

    <div class="mb-4">
        <label class="block font-semibold mb-1">Method</label>
        <select name="method" class="w-full border rounded p-2">
            <option value="cash" {{ old('method', $isEdit ? $payment->method : '') == 'cash' ? 'selected' : '' }}>Cash</option>
            <option value="bank" {{ old('method', $isEdit ? $payment->method : '') == 'bank' ? 'selected' : '' }}>Bank</option>
            <option value="online" {{ old('method', $isEdit ? $payment->method : '') == 'online' ? 'selected' : '' }}>Online</option>
        </select>
    </div>

    <button type="submit" class="bg-blue-500 text-white px-4 py-2 rounded hover:bg-blue-600">{{ $isEdit ? 'Update' : 'Create' }}</button>
    <a href="{{ route('payments.index') }}" class="ml-2 text-gray-600 hover:underline">Cancel</a>
</form>
