@extends('layouts.app')
@section('title', 'Payment Details')

@section('content')
<div class="bg-white p-6 rounded shadow">
    <h2 class="text-xl font-bold mb-4">Payment ID: {{ $payment->id }}</h2>
    <p><strong>Booking:</strong> {{ $payment->booking->plot->plot_number }} - {{ $payment->booking->customer_name }}</p>
    <p><strong>Amount:</strong> {{ $payment->amount }}</p>
    <p><strong>Payment Date:</strong> {{ $payment->payment_date->format('d M Y') }}</p>
    <p><strong>Method:</strong> {{ ucfirst($payment->method) }}</p>

    <a href="{{ route('payments.index') }}" class="mt-4 inline-block text-blue-500 hover:underline">Back to Payments</a>
</div>
@endsection
