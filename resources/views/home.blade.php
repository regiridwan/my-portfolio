@extends('layouts.app')

@section('title', 'Home')

@section('content')
<section class="relative bg-gradient-to-r from-black via-green-950 to-black py-32 px-6 overflow-hidden">
    <div class="max-w-6xl mx-auto flex flex-col-reverse lg:flex-row items-center justify-between gap-12">
        
        {{-- Teks kiri --}}
        <div class="text-center lg:text-left lg:w-1/2 space-y-6">
            <span class="inline-block bg-green-700 text-black px-4 py-1 rounded-full font-semibold text-sm">
                IT Student
            </span>

            <h1 class="text-5xl font-bold text-green-400">
                REGI RIDWAN <span class="text-white">GUNAWAN</span>
            </h1>

            <p class="text-white text-lg leading-relaxed">
                Halo, saya Regi Ridwan.  
                Seorang mahasiswa Teknik Informatika yang memiliki ketertarikan dalam 
                <span class="font-semibold text-green-400">pengembangan perangkat lunak, desain web,</span> 
                dan <span class="font-semibold text-green-400">teknologi terbaru</span>.  
                Portofolio ini saya buat sebagai media untuk menampilkan hasil karya, pengalaman, 
                serta perjalanan saya di dunia IT.
            </p>

            <div class="flex justify-center lg:justify-start gap-4 mt-4">
                {{-- Download CV --}}
                <a href="{{ asset('files/CV REGI RIDWAN GUNAWAN.pdf') }}" 
                   class="bg-green-500 text-black px-6 py-3 rounded-lg font-semibold shadow hover:bg-green-400 transition"
                   download>
                   Download CV
                </a>
            </div>
        </div>

{{-- Foto kanan --}}
<div class="lg:w-1/2 flex justify-center lg:justify-end">
    <img src="{{ asset('images/regi2.png') }}" alt="Profile Photo" 
         class="w-96 h-96 object-cover rounded-full shadow-2xl">
</div>
</div>


    {{-- ====== Sertifikat ====== --}}
    <div class="max-w-6xl mx-auto mt-16">
        <h3 class="text-2xl font-bold text-green-400 mb-6 text-center">Sertifikat</h3>
        <div class="marquee marquee-ltr">
            <div class="marquee-track">
                @foreach ([
                    'CyberSAFECBS-410.jpg',
                    'SERTIFIKAT MSIB.jpg',
                    'Sertifikat_Bisa Ai.jpg',
                    'Pelatihan Modern Ent-to-End Deep Learning Deplopmen and deploymen in Clude Producrion.jpg',
                    'Bahasa-Pemrograman-Go.png',
                    'Basic Cyber Scurity.png',
                    'Cloud-Computing.png',
                    'Cyber Scurity.png',
                    'Dasar Codeigniter 3.png',
                    'Dasar Dasar ReactJS.png',
                    'Dasar Internet Of Things dan pengamanannya.png',
                    'Dasar-Dasar-Python.png',
                    'Deeplearning.png',
                    'DevOps Backend .png',
                    'Information Retrieval for Biginer.png'
                ] as $c)
                <div class="bg-black/40 rounded-lg overflow-hidden border border-green-600 shadow-lg min-w-[150px]">
                    <div class="bg-green-600 text-black text-sm font-semibold text-center py-1">
                        Sertifikat
                    </div>
                    <img src="{{ asset('images/certificates/'.$c) }}"
                         class="h-24 w-full object-cover cursor-pointer hover:scale-105 transition"
                         onclick="openModal('{{ asset('images/certificates/'.$c) }}')">
                </div>
                @endforeach
            </div>
            <div class="marquee-track" aria-hidden="true">
                @foreach ([
                    'CyberSAFECBS-410.jpg',
                    'SERTIFIKAT MSIB.jpg',
                    'Sertifikat_Bisa Ai.jpg',
                    'Pelatihan Modern Ent-to-End Deep Learning Deplopmen and deploymen in Clude Producrion.jpg',
                    'Bahasa-Pemrograman-Go.png',
                    'Basic Cyber Scurity.png',
                    'Cloud-Computing.png',
                    'Cyber Scurity.png',
                    'Dasar Codeigniter 3.png',
                    'Dasar Dasar ReactJS.png',
                    'Dasar Internet Of Things dan pengamanannya.png',
                    'Dasar-Dasar-Python.png',
                    'Deeplearning.png',
                    'DevOps Backend .png',
                    'Information Retrieval for Biginer.png'
                ] as $c)
                <div class="bg-black/40 rounded-lg overflow-hidden border border-green-600 shadow-lg min-w-[150px]">
                    <div class="bg-green-600 text-black text-sm font-semibold text-center py-1">
                        Sertifikat
                    </div>
                    <img src="{{ asset('images/certificates/'.$c) }}" class="h-24 w-full object-cover">
                </div>
                @endforeach
            </div>
        </div>
    </div>

    {{-- ====== Portofolio ====== --}}
    <div class="max-w-6xl mx-auto mt-10 mb-10">
        <h3 class="text-2xl font-bold text-green-400 mb-6 text-center">Portofolio</h3>
        <div class="marquee marquee-rtl">
            <div class="marquee-track">
                @php
                    $projects = [
                        ['img' => 'fondasi.png', 'url' => 'https://bisa.ai/portofolio/detail/NTY5MQ'],
                        ['img' => 'rajaongkir.png', 'url' => 'https://bisa.ai/portofolio/detail/NTkxOQ'],
                        ['img' => 'flood.png', 'url' => 'https://bisa.ai/portofolio/detail/NjA0Ng'],
                        ['img' => 'door.png', 'url' => 'https://bisa.ai/portofolio/detail/NjQ3OA'],
                        ['img' => 'prediksi.png', 'url' => 'https://bisa.ai/portofolio/detail/NjM5Ng'],
                        ['img' => 'mahasiswa.png', 'url' => 'https://bisa.ai/portofolio/detail/NjM2Ng'],
                        ['img' => 'farming.png', 'url' => 'https://bisa.ai/portofolio/detail/NjI4Mg'],
                        ['img' => 'siber.png', 'url' => 'https://bisa.ai/portofolio/detail/NTg1Ng'],
                        ['img' => 'reactjs.png', 'url' => 'https://bisa.ai/portofolio/detail/NTg3Mw'],
                    ];
                @endphp

                @foreach ($projects as $p)
                <a href="{{ $p['url'] }}" target="_blank"
                   class="bg-black/40 rounded-lg overflow-hidden border border-green-600 shadow-lg min-w-[150px]">
                    <div class="bg-green-600 text-black text-sm font-semibold text-center py-1">
                        Project
                    </div>
                    <img src="{{ asset('images/portfolio/'.$p['img']) }}"
                         class="h-24 w-full object-cover hover:scale-105 transition">
                </a>
                @endforeach
            </div>
            <div class="marquee-track" aria-hidden="true">
                @foreach ($projects as $p)
                <a href="{{ $p['url'] }}" target="_blank"
                   class="bg-black/40 rounded-lg overflow-hidden border border-green-600 shadow-lg min-w-[150px]">
                    <div class="bg-green-600 text-black text-sm font-semibold text-center py-1">
                        Project
                    </div>
                    <img src="{{ asset('images/portfolio/'.$p['img']) }}" class="h-24 w-full object-cover">
                </a>
                @endforeach
            </div>
        </div>
    </div>
</section>

{{-- Modal sertifikat --}}
<div id="imageModal" class="hidden fixed inset-0 bg-black/80 flex items-center justify-center z-50">
    <span class="absolute top-4 right-6 text-white text-3xl cursor-pointer" onclick="closeModal()">&times;</span>
    <img id="modalImage" src="" class="max-h-[80%] max-w-[90%] rounded shadow-lg">
</div>
@endsection

@push('styles')
<style>
.marquee{
  position: relative;
  display: flex;
  overflow: hidden;
  gap: 1rem;
  mask-image: linear-gradient(90deg, transparent, #000 6%, #000 94%, transparent);
}
.marquee-track{
  display: flex;
  align-items: center;
  gap: 1rem;
  flex-shrink: 0;
  min-width: 100%;
  animation: marquee-x var(--dur, 40s) linear infinite;
}
.marquee-rtl .marquee-track{ animation-direction: normal; }
.marquee-ltr .marquee-track{ animation-direction: reverse; }
.marquee:hover .marquee-track{ animation-play-state: paused; }
@keyframes marquee-x{ from{transform:translateX(0);} to{transform:translateX(-100%);} }
</style>
@endpush

@push('scripts')
<script>
function openModal(src){
  const img = document.getElementById('modalImage');
  const modal = document.getElementById('imageModal');
  img.src = src;
  modal.classList.remove('hidden');
}
function closeModal(){
  document.getElementById('imageModal').classList.add('hidden');
}
document.getElementById('imageModal').addEventListener('click', (e)=>{
  if(e.target.id === 'imageModal') closeModal();
});
document.addEventListener('keydown', (e)=>{
  if(e.key === 'Escape') closeModal();
});
</script>
@endpush
