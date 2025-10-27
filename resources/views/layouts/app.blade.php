<!DOCTYPE html>
<html lang="bn">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'ড্যাশবোর্ড')</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body class="bg-gray-100 flex flex-col min-h-screen">

    {{-- Top Navbar --}}
    <header class="bg-green-800 text-white flex justify-between items-center px-6 py-4 shadow">
        <div class="flex items-center gap-4">
            <h1 class="text-2xl font-bold">জলজোছনা</h1>
        </div>
         <div class="flex items-center gap-4">
            <input type="text" placeholder="খুঁজুন..." class="pl-4 pr-4 py-2 rounded-lg text-gray-800 w-64">
        </div>
        <nav class="flex gap-4">
            <a href="{{ route('dashboard') }}" class="px-4 py-2 rounded-lg hover:bg-green-700 transition">Overview</a>
            <a href="{{ route('bookings.index') }}" class="px-4 py-2 rounded-lg hover:bg-green-700 transition">Booking</a>
            <a href="{{ route('plots.index') }}" class="px-4 py-2 rounded-lg hover:bg-green-700 transition">Plot</a>
            <a href="{{ route('reports.index') }}" class="px-4 py-2 rounded-lg hover:bg-green-700 transition">Report</a>
        </nav>
    </header>

    {{-- Main Content --}}
    <main class="flex-1 p-6">
        @yield('content')
    </main>
    <footer class="bg-green-900 text-white py-4 mt-auto">
        <div class="container mx-auto text-center text-sm">
            &copy; {{ date('Y') }} জলজোছনা. সব অধিকার সংরক্ষিত।
        </div>
    </footer>

</body>
</html>
