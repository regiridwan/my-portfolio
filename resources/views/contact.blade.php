@extends('layouts.app')

@section('title', 'Contact')

@section('content')
<section class="py-20 bg-black">
    <div class="max-w-6xl mx-auto text-center">
        <h2 class="text-4xl font-bold mb-12 text-white">Contact Me</h2>
        
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-6">
            
            <!-- Email -->
            <div class="bg-gray-900 rounded-xl shadow-lg p-6 flex flex-col items-center justify-center h-48 hover:scale-105 transition transform">
                <div class="w-10 h-10 flex items-center justify-center rounded-full bg-green-700 text-black mb-3">
                    <!-- Icon Email -->
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 12l-4-4-4 4m8 0l-4 4-4-4"/>
                    </svg>
                </div>
                <h3 class="text-white font-semibold text-lg">Email</h3>
                <p class="text-green-400 text-sm">regiridwan220@gmail.com</p>
            </div>

            <!-- Phone -->
            <div class="bg-gray-900 rounded-xl shadow-lg p-6 flex flex-col items-center justify-center h-48 hover:scale-105 transition transform">
                <div class="w-10 h-10 flex items-center justify-center rounded-full bg-green-700 text-black mb-3">
                    <!-- Icon Phone -->
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5h2l3.6 7.59L5.25 17a2 2 0 002.75 2.75L13 15.4l7.59 3.6H21a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2z"/>
                    </svg>
                </div>
                <h3 class="text-white font-semibold text-lg">Phone</h3>
                <p class="text-green-400 text-sm">081230046693</p>
            </div>

            <!-- Location -->
            <div class="bg-gray-900 rounded-xl shadow-lg p-6 flex flex-col items-center justify-center h-48 hover:scale-105 transition transform">
                <div class="w-10 h-10 flex items-center justify-center rounded-full bg-green-700 text-black mb-3">
                    <!-- Icon Location -->
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 11c1.38 0 2.5-1.12 2.5-2.5S13.38 6 12 6s-2.5 1.12-2.5 2.5S10.62 11 12 11z" />
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 2C8.13 2 5 5.13 5 9c0 5.25 7 13 7 13s7-7.75 7-13c0-3.87-3.13-7-7-7z"/>
                    </svg>
                </div>
                <h3 class="text-white font-semibold text-lg">Location</h3>
                <p class="text-green-400 text-sm">Bandung, Indonesia</p>
            </div>

            <!-- LinkedIn -->
            <div class="bg-gray-900 rounded-xl shadow-lg p-6 flex flex-col items-center justify-center h-48 hover:scale-105 transition transform">
                <div class="w-10 h-10 flex items-center justify-center rounded-full bg-green-700 text-black mb-3">
                    <!-- Icon LinkedIn -->
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M19 0h-14C2.24 0 0 2.24 0 5v14c0 2.76 2.24 5 5 5h14c2.77 0 5-2.24 5-5V5c0-2.76-2.23-5-5-5zM8 19H5V9h3v10zM6.5 7.5C5.67 7.5 5 6.83 5 6s.67-1.5 1.5-1.5S8 5.17 8 6s-.67 1.5-1.5 1.5zM20 19h-3v-5c0-1.1-.9-2-2-2s-2 .9-2 2v5h-3V9h3v1.34C13.5 9.5 14.67 9 16 9c2.21 0 4 1.79 4 4v6z"/>
                    </svg>
                </div>
                <h3 class="text-white font-semibold text-lg">LinkedIn</h3>
                <a href="https://www.linkedin.com/in/regi-ridwan-gunawan" target="_blank" class="text-green-400 hover:underline text-sm">Connect with me</a>
            </div>

            <!-- Instagram -->
            <div class="bg-gray-900 rounded-xl shadow-lg p-6 flex flex-col items-center justify-center h-48 hover:scale-105 transition transform">
                <div class="w-10 h-10 flex items-center justify-center rounded-full bg-green-700 text-black mb-3">
                    <!-- Icon Instagram -->
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M7 2C4.24 2 2 4.24 2 7v10c0 2.76 2.24 5 5 5h10c2.77 0 5-2.24 5-5V7c0-2.76-2.23-5-5-5H7zm10 2c1.65 0 3 1.35 3 3v10c0 1.65-1.35 3-3 3H7c-1.65 0-3-1.35-3-3V7c0-1.65 1.35-3 3-3h10zm-5 3a5 5 0 100 10 5 5 0 000-10zm0 2c1.66 0 3 1.34 3 3s-1.34 3-3 3a3 3 0 010-6zm4.5-3a1.5 1.5 0 100 3 1.5 1.5 0 000-3z"/>
                    </svg>
                </div>
                <h3 class="text-white font-semibold text-lg">Instagram</h3>
                <a href="https://instagram.com/__giw04" target="_blank" class="text-green-400 hover:underline text-sm">@__giw04</a>
            </div>

        </div>
    </div>
</section>
@endsection
