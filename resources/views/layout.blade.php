<!DOCTYPE html>
<html lang="bn">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Jol Jochna Admin</title>
  <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
</head>
<body class="bg-gray-100 min-h-screen">
  <nav class="bg-green-700 text-white p-4 flex gap-4">
    <a href="{{ route('dashboard') }}">Dashboard</a>
    <a href="{{ route('bookings') }}">Bookings</a>
    <a href="{{ route('plots') }}">Plots</a>
    <a href="{{ route('payments') }}">Payments</a>
    <a href="{{ route('reports') }}">Reports</a>
  </nav>
  <main class="p-6">
    @yield('content')
  </main>
</body>
</html>
