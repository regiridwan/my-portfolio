@extends('layouts.app')

@section('title', 'Portfolio')

@section('content')
<section class="py-20 bg-black">
    <div class="max-w-6xl mx-auto text-center">
        <h2 class="text-4xl font-bold mb-12 text-green-400">My Projects</h2>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            @php
                $projects = [
                    ['title' => 'Fondasi Keterampilan Pemrograman Masa Depan', 'image' => 'fondasi.png', 'link' => 'https://bisa.ai/portofolio/detail/NTY5MQ'],
                    ['title' => 'Integrasi RajaOngkir di React Native', 'image' => 'rajaongkir.png', 'link' => 'https://bisa.ai/portofolio/detail/NTkxOQ'],
                    ['title' => 'IoT-Based Flood Monitoring with ESP32 and Flask', 'image' => 'flood.png', 'link' => 'https://bisa.ai/portofolio/detail/NjA0Ng'],
                    ['title' => 'IoT-Based Smart Door Security System', 'image' => 'door.png', 'link' => 'https://bisa.ai/portofolio/detail/NjQ3OA'],
                    ['title' => 'Keamanan Siber 101', 'image' => 'siber.png', 'link' => 'https://bisa.ai/portofolio/detail/NTg1Ng'],
                    ['title' => 'Perjalanan dengan ReactJS', 'image' => 'reactjs.png', 'link' => 'https://bisa.ai/portofolio/detail/NTg3Mw'],
                    ['title' => 'Prediksi Keberhasilan Siswa dengan Deep Learning', 'image' => 'prediksi.png', 'link' => 'https://bisa.ai/portofolio/detail/NjM5Ng'],
                    ['title' => 'Sistem Manajemen Data Mahasiswa', 'image' => 'mahasiswa.png', 'link' => 'https://bisa.ai/portofolio/detail/NjM2Ng'],
                    ['title' => 'The Future of Farming IoT in Agriculture', 'image' => 'farming.png', 'link' => 'https://bisa.ai/portofolio/detail/NjI4Mg'],
                ];
            @endphp

            @foreach($projects as $project)
            <div class="relative group overflow-hidden rounded-lg shadow-lg cursor-pointer">
                <img src="{{ asset('images/portfolio/' . $project['image']) }}" 
                     alt="{{ $project['title'] }}" 
                     class="w-full h-60 object-cover transition-transform duration-500 group-hover:scale-105">

                <div class="absolute inset-0 bg-black bg-opacity-70 flex flex-col justify-center items-center opacity-0 group-hover:opacity-100 transition-opacity">
                    <h3 class="text-green-400 text-2xl font-bold mb-2">{{ $project['title'] }}</h3>
                    <a href="{{ $project['link'] }}" target="_blank" 
                       class="text-green-300 underline hover:text-green-200">
                       View Project
                    </a>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>
@endsection
