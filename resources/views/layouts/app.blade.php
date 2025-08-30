<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'My Portfolio')</title>
    <script src="https://cdn.tailwindcss.com"></script>

    {{-- tambahkan ini agar CSS dari halaman bisa masuk --}}
    @stack('styles')
</head>
<body class="bg-black text-green-400">

<header class="p-4 bg-gray-900 shadow-md flex justify-between items-center">
    <h1 class="text-xl font-bold text-green-400">Regi Ridwan</h1>
    <nav>
        <a href="{{ route('home') }}" class="mx-2 hover:text-green-500">Home</a>
        <a href="{{ route('about') }}" class="mx-2 hover:text-green-500">About</a>
        <a href="{{ route('portfolio') }}" class="mx-2 hover:text-green-500">Portfolio</a>
        <a href="{{ route('certificates') }}" class="mx-2 hover:text-green-500">Sertifikat</a>
        <a href="{{ route('contact') }}" class="mx-2 hover:text-green-500">Contact</a>
    </nav>
</header>

<main>
    @yield('content')
</main>

 <!-- Footer -->
    <footer class="bg-gray-900 text-center py-6 text-green-400">
        © 2025 Regi Ridwan. All rights reserved.
    </footer>

{{-- tambahkan ini agar JS dari halaman bisa masuk --}}
@stack('scripts')
</body>
</html>
