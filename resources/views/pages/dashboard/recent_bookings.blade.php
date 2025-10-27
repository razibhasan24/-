@extends('layouts.app')
@section('title', 'বুকিং তালিকা')
@section('header', 'সাম্প্রতিক বুকিং')

@section('content')
<div class="bg-white rounded-xl shadow-lg p-6">
    <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-4 mb-6">
        <h2 class="text-2xl font-bold text-gray-800">বুকিং তালিকা</h2>
        <div class="flex flex-col md:flex-row gap-3 w-full md:w-auto">
            <form method="GET" class="flex gap-3 items-center">
                <div class="relative">
                    <input type="text" name="search" placeholder="অনুসন্ধান করুন..." value="{{ request('search') }}"
                           class="pl-10 pr-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-transparent w-full md:w-64">
                    <svg class="absolute left-3 top-1/2 transform -translate-y-1/2 w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M21 21l-4.35-4.35M11 19a8 8 0 100-16 8 8 0 000 16z"/>
                    </svg>
                </div>
                <select name="plot_size" class="px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-transparent">
                    <option value="">সব প্লট সাইজ</option>
                    <option value="২.৫ কাঠা" {{ request('plot_size')=='২.৫ কাঠা' ? 'selected':'' }}>২.৫ কাঠা</option>
                    <option value="৩.৭৫ কাঠা" {{ request('plot_size')=='৩.৭৫ কাঠা' ? 'selected':'' }}>৩.৭৫ কাঠা</option>
                    <option value="৫ কাঠা" {{ request('plot_size')=='৫ কাঠা' ? 'selected':'' }}>৫ কাঠা</option>
                </select>
                <button type="submit" class="px-4 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700 transition-colors">Filter</button>
            </form>
        </div>
    </div>

    <div class="overflow-x-auto">
        <table class="w-full">
            <thead>
            <tr class="bg-gray-50">
                <th class="px-4 py-3 text-left text-sm font-semibold text-gray-700">নাম</th>
                <th class="px-4 py-3 text-left text-sm font-semibold text-gray-700">যোগাযোগ</th>
                <th class="px-4 py-3 text-left text-sm font-semibold text-gray-700">প্লট</th>
                <th class="px-4 py-3 text-left text-sm font-semibold text-gray-700">মূল্য</th>
                <th class="px-4 py-3 text-left text-sm font-semibold text-gray-700">পরিশোধিত</th>
                <th class="px-4 py-3 text-left text-sm font-semibold text-gray-700">অবস্থা</th>
                <th class="px-4 py-3 text-left text-sm font-semibold text-gray-700">তারিখ</th>
            </tr>
            </thead>
            <tbody>
            @forelse($bookings as $booking)
                <tr class="border-t hover:bg-gray-50 transition-colors">
                    <td class="px-4 py-4">{{ $booking->customer_name }}</td>
                    <td class="px-4 py-4">{{ $booking->phone }}<br>{{ $booking->email }}</td>
                    <td class="px-4 py-4">{{ $booking->plot->plot_number ?? '-' }}<br>{{ $booking->plot->size ?? '-' }}</td>
                    <td class="px-4 py-4">৳{{ number_format($booking->amount) }}</td>
                    <td class="px-4 py-4">৳{{ number_format($booking->paid) }}</td>
                    <td class="px-4 py-4">
                        <span class="px-3 py-1 rounded-full text-sm font-semibold
                        {{ $booking->status=='active'?'bg-green-100 text-green-700':($booking->status=='pending'?'bg-yellow-100 text-yellow-700':'bg-blue-100 text-blue-700') }}">
                            {{ ucfirst($booking->status) }}
                        </span>
                    </td>
                    <td class="px-4 py-4">{{ $booking->booking_date->format('d-m-Y') }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" class="text-center py-6 text-gray-500">কোনো বুকিং পাওয়া যায়নি</td>
                </tr>
            @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-4">
        {{ $bookings->withQueryString()->links() }}
    </div>
</div>
@endsection
