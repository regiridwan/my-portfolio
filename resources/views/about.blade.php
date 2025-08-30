@extends('layouts.app')

@section('title', 'About')

@section('content')
<section class="py-20 bg-gray-900">
    <div class="max-w-5xl mx-auto text-center">
        <h2 class="text-4xl font-bold mb-12 text-green-400">About Me</h2>

        <!-- Profil -->
<p class="mb-12 text-lg text-white leading-relaxed">
    Mahasiswa S1 Teknik Informatika dengan minat besar dalam pengembangan aplikasi web. 
    Terbiasa menggunakan <span class="text-green-400">HTML, CSS, JavaScript</span>, serta framework 
    <span class="text-green-400">React, Laravel, dan CodeIgniter</span>.  
    Pernah mengikuti studi independen di bidang <span class="text-green-400">Cyber Security</span> dengan pembelajaran teori dan praktik.  
    Terbuka terhadap feedback, cepat beradaptasi, dan antusias untuk terus belajar teknologi baru.
</p>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-8 text-left">
            
            <!-- Skills -->
<div class="bg-black border border-green-500 p-6 rounded-lg shadow hover:shadow-lg transition">
    <h3 class="text-2xl font-semibold mb-4 text-green-400">Skills</h3>
    <ul class="list-disc pl-5 text-white space-y-2">
        <li>
            <span class="font-semibold text-green-400">Programming Languages:</span> 
            C, C++, Java, Python, PHP, JavaScript, SQL, HTML, CSS
        </li>
        <li>
            <span class="font-semibold text-green-400">Framework & Library:</span> 
            React, Laravel, CodeIgniter
        </li>
        <li>
            <span class="font-semibold text-green-400">Database:</span> 
            MySQL / SQL
        </li>
        <li>
            <span class="font-semibold text-green-400">Tools & Design:</span> 
            Git, Figma, Canva, Blender (basic)
        </li>
        <li>
            <span class="font-semibold text-green-400">Other:</span> 
            Scratch, Microsoft Office, Windows OS
        </li>
    </ul>
</div>


            <!-- Education & Experience -->
            <div class="bg-black border border-green-500 p-6 rounded-lg shadow hover:shadow-lg transition">
                <h3 class="text-2xl font-semibold mb-4 text-green-400">Education</h3>
                <p class="text-white">
                    <span class="font-semibold">Universitas Islam Nusantara</span><br>
                    S1 Teknik Informatika (2022 - sekarang)<br>
                    IPK: 3.79 / 4.00
                </p>

                <h3 class="text-2xl font-semibold mt-6 mb-4 text-green-400">Experience</h3>
                <ul class="list-disc pl-5 text-white space-y-2">
                    <li><span class="font-semibold">Trainer Coding – AfterSchola</span> (Feb 2025 - Sekarang)<br>
                        Mengajar dasar-dasar pemrograman dengan Scratch & proyek interaktif.
                    </li>
                    <li><span class="font-semibold">Studi Independen MSIB Batch 7 – Bisa AI</span> (Sep - Des 2024)<br>
                        Program Cyber Security, Cloud Computing, Fullstack, DevOps, IoT.
                    </li>
        
                </ul>
            </div>
        </div>

        <!-- Organization -->
        <div class="bg-black border border-green-500 p-6 rounded-lg shadow hover:shadow-lg transition mt-10 text-left">
            <h3 class="text-2xl font-semibold mb-4 text-green-400">Organizational Experience</h3>
            <ul class="list-disc pl-5 text-white space-y-2">
                <li><span class="font-semibold">Ketua Angkatan Paskibra</span> (2019 - 2020)</li>
                <li><span class="font-semibold">Ketua Umum Paskibra</span> (2020 - 2021)</li>
                <li><span class="font-semibold">Anggota Majelis Perwakilan Kelas (MPK)</span> – SMA PGRI 31 Pangalengan (2019 - 2020)</li>
            </ul>
        </div>
    </div>
</section>
@endsection
