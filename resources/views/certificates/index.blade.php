@extends('layouts.app')

@section('title', 'Sertifikat')

@section('content')
<section class="bg-black py-20 px-6">
    <div class="max-w-6xl mx-auto">
        
        {{-- Sertifikat Saya --}}
        <h2 class="text-4xl font-bold text-green-400 mb-12 text-center">Sertifikat Saya</h2>
        <div class="grid sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-8 mb-20">
            @php
                $myCertificates = [
                    ['title' => 'CyberSAFE CBS-410', 'file' => 'CyberSAFECBS-410.jpg'],
                    ['title' => 'MSIB', 'file' => 'SERTIFIKAT MSIB.jpg'],
                    ['title' => 'Bisa AI', 'file' => 'Sertifikat_Bisa Ai.jpg'],
                    ['title' => 'Pelatihan Modern Ent-to-End Deep Learning Deplopmen and deploymen in Clude Producrion', 'file' => 'Pelatihan Modern Ent-to-End Deep Learning Deplopmen and deploymen in Clude Producrion.jpg'],
                ];
            @endphp

            @foreach($myCertificates as $certificate)
            <div class="bg-gray-900 p-4 rounded-lg shadow hover:shadow-2xl transition cursor-pointer"
                 onclick="openModal('{{ asset('images/certificates/' . $certificate['file']) }}', '{{ $certificate['title'] }}')">
                <img src="{{ asset('images/certificates/' . $certificate['file']) }}" 
                     alt="{{ $certificate['title'] }}" 
                     class="rounded-lg mb-4 w-full h-48 object-cover">
                <h3 class="text-lg font-semibold text-green-400 text-center">{{ $certificate['title'] }}</h3>
            </div>
            @endforeach
        </div>

        {{-- Sertifikat Course --}}
        <h2 class="text-4xl font-bold text-green-400 mb-12 text-center">Sertifikat Course</h2>
        <div class="grid sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-8">
            @php
                $courseCertificates = [
                    ['title' => 'Bahasa Pemrograman Go', 'file' => 'Bahasa-Pemrograman-Go.png'],
                    ['title' => 'Basic Cyber Security', 'file' => 'Basic Cyber Scurity.png'],
                    ['title' => 'Cloud Computing', 'file' => 'Cloud-Computing.png'],
                    ['title' => 'Cyber Security', 'file' => 'Cyber Scurity.png'],
                    ['title' => 'Dasar Codeigniter 3', 'file' => 'Dasar Codeigniter 3.png'],
                    ['title' => 'Dasar Dasar ReactJS', 'file' => 'Dasar Dasar ReactJS.png'],
                    ['title' => 'Dasar Internet Of Things dan Pengamanannya', 'file' => 'Dasar Internet Of Things dan pengamanannya.png'],
                    ['title' => 'Dasar Dasar Python', 'file' => 'Dasar-Dasar-Python.png'],
                    ['title' => 'Deep Learning', 'file' => 'Deeplearning.png'],
                    ['title' => 'DevOps Backend', 'file' => 'DevOps Backend .png'],
                    ['title' => 'Information Retrieval for Beginner', 'file' => 'Information Retrieval for Biginer.png'],
                ];
            @endphp

            @foreach($courseCertificates as $certificate)
            <div class="bg-gray-900 p-4 rounded-lg shadow hover:shadow-2xl transition cursor-pointer"
                 onclick="openModal('{{ asset('images/certificates/' . $certificate['file']) }}', '{{ $certificate['title'] }}')">
                <img src="{{ asset('images/certificates/' . $certificate['file']) }}" 
                     alt="{{ $certificate['title'] }}" 
                     class="rounded-lg mb-4 w-full h-48 object-cover">
                <h3 class="text-lg font-semibold text-green-400 text-center">{{ $certificate['title'] }}</h3>
            </div>
            @endforeach
        </div>
    </div>
</section>

<!-- Modal -->
<div id="imageModal" class="hidden fixed inset-0 bg-black bg-opacity-80 flex items-center justify-center z-50">
    <div class="relative">
        <button onclick="closeModal()" class="absolute top-2 right-2 text-white text-3xl font-bold">&times;</button>
        <img id="modalImage" src="" alt="" class="max-h-[80vh] max-w-[90vw] rounded-lg shadow-2xl">
        <p id="modalTitle" class="text-center text-green-400 mt-4 text-lg"></p>
    </div>
</div>

<script>
    function openModal(src, title) {
        document.getElementById('modalImage').src = src;
        document.getElementById('modalTitle').innerText = title;
        document.getElementById('imageModal').classList.remove('hidden');
    }

    function closeModal() {
        document.getElementById('imageModal').classList.add('hidden');
    }

    // Tutup modal kalau klik di luar gambar
    document.getElementById('imageModal').addEventListener('click', function(e) {
        if (e.target === this) closeModal();
    });
</script>
@endsection
