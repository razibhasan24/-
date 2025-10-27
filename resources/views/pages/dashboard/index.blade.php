@extends('layouts.app')

@section('title', 'ড্যাশবোর্ড')
@section('content')

<div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-6">

    {{-- মোট বুকিং --}}
    <div class="bg-gradient-to-br from-green-100 to-green-200 rounded-2xl shadow-lg p-6 transform transition-transform hover:-translate-y-2 hover:shadow-2xl">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-gray-700 text-sm font-medium mb-2">মোট বুকিং</p>
                <h3 class="text-3xl font-bold text-gray-900">{{ $totalBookings }}</h3>
                <p class="text-gray-500 text-sm mt-1">সর্বমোট গ্রাহক</p>
            </div>
            <div class="p-4 bg-green-500 rounded-full text-white shadow-md">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7H3v12a2 2 0 002 2z"/>
                </svg>
            </div>
        </div>
    </div>

    {{-- সক্রিয় বুকিং --}}
    <div class="bg-gradient-to-br from-blue-100 to-blue-200 rounded-2xl shadow-lg p-6 transform transition-transform hover:-translate-y-2 hover:shadow-2xl">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-gray-700 text-sm font-medium mb-2">সক্রিয় বুকিং</p>
                <h3 class="text-3xl font-bold text-gray-900">{{ $activeBookings }}</h3>
                <p class="text-gray-500 text-sm mt-1">চলমান লেনদেন</p>
            </div>
            <div class="p-4 bg-blue-500 rounded-full text-white shadow-md">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-6h6v6m-3-6V3m0 6v6"/>
                </svg>
            </div>
        </div>
    </div>

    {{-- মোট আয় --}}
    <div class="bg-gradient-to-br from-yellow-100 to-yellow-200 rounded-2xl shadow-lg p-6 transform transition-transform hover:-translate-y-2 hover:shadow-2xl">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-gray-700 text-sm font-medium mb-2">মোট আয়</p>
                <h3 class="text-3xl font-bold text-gray-900">৳{{ number_format($totalRevenue) }}</h3>
                <p class="text-gray-500 text-sm mt-1">প্রাপ্ত অর্থ</p>
            </div>
            <div class="p-4 bg-yellow-500 rounded-full text-white shadow-md">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c1.657 0 3-1.343 3-3S13.657 2 12 2s-3 1.343-3 3 1.343 3 3 3zm0 0v6m0 0h6m-6 0H6"/>
                </svg>
            </div>
        </div>
    </div>

    {{-- উপলব্ধ প্লট --}}
    <div class="bg-gradient-to-br from-purple-100 to-purple-200 rounded-2xl shadow-lg p-6 transform transition-transform hover:-translate-y-2 hover:shadow-2xl">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-gray-700 text-sm font-medium mb-2">উপলব্ধ প্লট</p>
                <h3 class="text-3xl font-bold text-gray-900">{{ $availablePlots }}</h3>
                <p class="text-gray-500 text-sm mt-1">বিক্রয়ের জন্য</p>
            </div>
            <div class="p-4 bg-purple-500 rounded-full text-white shadow-md">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h18v18H3V3z"/>
                </svg>
            </div>
        </div>
    </div>

</div>

<div class="bg-white rounded-xl shadow-lg p-6 mb-6">
    <div class="flex flex-col gap-4">
        <div class="border rounded overflow-hidden">
            <img src="{{ asset('uploads/brochure/page_1.jpg') }}" alt="Page 1" class="w-full h-auto">
        </div>
        </div>
</div>

{{-- Charts --}}
<div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-6">

    {{-- মাসিক বিক্রয় --}}
    <div class="bg-gradient-to-br from-green-50 to-green-100 rounded-2xl shadow-lg p-6 transform transition-transform hover:-translate-y-2 hover:shadow-2xl">
        <div class="flex items-center justify-between mb-4">
            <h3 class="text-xl font-bold text-gray-800 flex items-center gap-2">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-green-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3v18h18"/>
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 9h18M3 15h18"/>
                </svg>
                মাসিক বিক্রয়
            </h3>
            <span class="text-sm text-gray-500">সম্প্রতি ১২ মাস</span>
        </div>
        <canvas id="salesChart" height="250" class="rounded-lg bg-white p-2 shadow-inner"></canvas>
    </div>

    {{-- আয়ের প্রবণতা --}}
    <div class="bg-gradient-to-br from-blue-50 to-blue-100 rounded-2xl shadow-lg p-6 transform transition-transform hover:-translate-y-2 hover:shadow-2xl">
        <div class="flex items-center justify-between mb-4">
            <h3 class="text-xl font-bold text-gray-800 flex items-center gap-2">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-blue-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 11V3m0 8v8m-5-5h8"/>
                </svg>
                আয়ের প্রবণতা
            </h3>
            <span class="text-sm text-gray-500">সম্প্রতি ১২ মাস</span>
        </div>
        <canvas id="revenueChart" height="250" class="rounded-lg bg-white p-2 shadow-inner"></canvas>
    </div>

</div>

{{-- Recent Bookings Table --}}
<div class="bg-white rounded-2xl shadow-lg p-6 mb-6">
    <h3 class="text-2xl font-bold mb-6 text-gray-800 flex items-center gap-2">
        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-indigo-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-6h6v6m2 4H7a2 2 0 01-2-2V7a2 2 0 012-2h3l2 3h4l2-3h3a2 2 0 012 2v12a2 2 0 01-2 2z"/>
        </svg>
        সাম্প্রতিক বুকিং
    </h3>

    <div class="overflow-x-auto rounded-lg">
        <table class="min-w-full divide-y divide-gray-200">
            <thead>
                <tr>
                    <th class="px-6 py-3 bg-indigo-50 text-left text-sm font-semibold text-indigo-700">নাম</th>
                    <th class="px-6 py-3 bg-purple-50 text-left text-sm font-semibold text-purple-700">যোগাযোগ</th>
                    <th class="px-6 py-3 bg-green-50 text-left text-sm font-semibold text-green-700">প্লট</th>
                    <th class="px-6 py-3 bg-yellow-50 text-left text-sm font-semibold text-yellow-700">মূল্য</th>
                    <th class="px-6 py-3 bg-pink-50 text-left text-sm font-semibold text-pink-700">পরিশোধিত</th>
                    <th class="px-6 py-3 bg-blue-50 text-left text-sm font-semibold text-blue-700">অবস্থা</th>
                    <th class="px-6 py-3 bg-gray-50 text-left text-sm font-semibold text-gray-700">তারিখ</th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
                @forelse($recentBookings as $booking)
                    <tr class="hover:bg-gray-50 transition-colors">
                        <td class="px-6 py-4 font-medium text-gray-800 bg-indigo-50">{{ $booking->customer_name }}</td>
                        <td class="px-6 py-4 text-gray-600 bg-purple-50">{{ $booking->phone }}<br>{{ $booking->email }}</td>
                        <td class="px-6 py-4 text-gray-600 bg-green-50">{{ $booking->plot->plot_number ?? '-' }}<br>{{ $booking->plot->size ?? '-' }}</td>
                        <td class="px-6 py-4 text-gray-800 bg-yellow-50">৳{{ number_format($booking->amount) }}</td>
                        <td class="px-6 py-4 text-gray-800 bg-pink-50">৳{{ number_format($booking->paid) }}</td>
                        <td class="px-6 py-4 bg-blue-50">
                            <span class="px-3 py-1 rounded-full text-sm font-semibold
                                {{ $booking->status=='active'?'bg-green-100 text-green-700':($booking->status=='pending'?'bg-yellow-100 text-yellow-700':'bg-blue-100 text-blue-700') }}">
                                {{ ucfirst($booking->status) }}
                            </span>
                        </td>
                        <td class="px-6 py-4 text-gray-600 bg-gray-50">{{ \Carbon\Carbon::parse($booking->booking_date)->format('d-m-Y') }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="text-center py-6 text-gray-500">কোনো বুকিং পাওয়া যায়নি</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>



{{-- Brochure / Images --}}
<div class="bg-white rounded-xl shadow-lg p-6 mb-6">
    <div class="flex flex-col gap-4">
        <div class="border rounded overflow-hidden">
            <img src="{{ asset('uploads/brochure/page_2.jpg') }}" alt="Page 2" class="w-full h-auto">
        </div>
    </div>
</div>

{{-- Chart JS --}}
<script>
const salesCtx = document.getElementById('salesChart').getContext('2d');
new Chart(salesCtx, {
    type: 'bar',
    data: {
        labels: {!! json_encode($salesData['months']) !!},
        datasets: [{
            label: 'বিক্রয়',
            data: {!! json_encode($salesData['values']) !!},
            backgroundColor: '#0a4d2e'
        }]
    },
    options: { responsive:true, plugins:{legend:{display:false}}, scales:{y:{beginAtZero:true}} }
});

const revenueCtx = document.getElementById('revenueChart').getContext('2d');
new Chart(revenueCtx, {
    type: 'line',
    data: {
        labels: {!! json_encode($revenueData['months']) !!},
        datasets: [{
            label: 'আয়',
            data: {!! json_encode($revenueData['values']) !!},
            borderColor: '#1a7a4a',
            backgroundColor: 'rgba(26,122,74,0.2)',
            tension: 0.4,
            fill: true,
        }]
    },
    options: { responsive:true, plugins:{legend:{display:false}}, scales:{y:{beginAtZero:true}} }
});
</script>

@endsection
