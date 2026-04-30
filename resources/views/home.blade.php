@extends('layouts.app')

@section('title', 'Tasty Food - Home')

@section('content')
@php
// $cards is for the dark background section which we keep static for now, or just use static images.
$cards = [
    ['img' => 'images/img-1.png'],
    ['img' => 'images/img-2.png'],
    ['img' => 'images/img-3.png'],
    ['img' => 'images/img-4.png']
];

$mainNews = $recentNews->first();
$otherNews = $recentNews->skip(1)->take(4);
@endphp

<style>
    /* Styling khusus agar sesuai mockup */
    .hero-btn {
        background-color: hsl(0, 68%, 6%);
        color: #fff;
        padding: 14px 40px;
        text-transform: uppercase;
        font-weight: 700;
        font-size: 11px;
        letter-spacing: 1px;
        transition: 0.3s;
    }
    .hero-btn:hover {
        background-color: #ecdcdc;
    }
    .read-more {
        color: #eab308; /* Yellow-500 */
        font-weight: 800;
        font-size: 10px;
        text-transform: uppercase;
    }
    .black-btn {
        background-color: #000;
        color: #fff;
        padding: 12px 30px;
        font-size: 11px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 1px;
    }
    
    /* Menyembunyikan scrollbar untuk horizontal scroll */
    .hide-scroll::-webkit-scrollbar {
        display: none;
    }
    .hide-scroll {
        -ms-overflow-style: none;
        scrollbar-width: none;
    }
</style>

{{-- 1. HERO SECTION --}}
<header class="relative flex flex-col md:flex-row items-center px-6 md:px-16 lg:px-24 pt-32 pb-12 md:py-20 md:pt-40 max-w-[1400px] mx-auto min-h-[600px] bg-white">
    <div class="w-full md:w-1/2 z-10 text-center md:text-left" data-aos="fade-right" data-aos-delay="200">
        <div class="w-20 h-[3px] bg-black/20 mb-8 mx-auto md:mx-0"></div>
        <h1 class="text-4xl md:text-5xl lg:text-6xl font-light text-black leading-none uppercase mb-1 tracking-wide">Healthy</h1>
        <h2 class="text-5xl md:text-6xl lg:text-7xl font-black text-black uppercase leading-tight md:leading-[0.9] mb-8 tracking-tighter">Tasty Food</h2>
        <p class="text-gray-900 text-sm md:text-base leading-relaxed max-w-md mb-10 mx-auto md:mx-0 font-medium">
            <i> ipsum dolor sit amet, consectetur adipiscing elit. Phasellus accumsan libero id orci elementum, convallis ac sed magna. Nam vulputate, nisi non mattis eleifend, neque dui auctor libero.</i>
        </p>
        <a href="{{ url('/tentang') }}" class="hero-btn inline-block rounded-lg shadow-xl shadow-black/10">
            Tentang Kami
        </a>
    </div>

    <div class="w-full md:w-1/2 relative mt-16 md:mt-0 flex justify-center lg:justify-end" data-aos="zoom-in" data-aos-delay="400">
        <div class="relative w-72 h-72 md:w-[450px] md:h-[450px] lg:w-[550px] lg:h-[550px]">
            {{-- Menggunakan border putih tebal seperti di desain dan shadow tipis --}}
            <img src="{{ asset('images/img-4-2000x2000.png') }}"
                class="w-full h-full object-cover rounded-full shadow-[0_20px_50px_rgba(0,0,0,0.15)] border-[15px] md:border-[20px] border-white transform hover:rotate-6 transition-transform duration-700">
        </div>
    </div>
</header>

{{-- 2. TENTANG KAMI --}}
<section class="py-20 px-6 bg-white text-center" data-aos="fade-up">
    <div class="max-w-3xl mx-auto">
        <h3 class="text-xl md:text-2xl font-black uppercase text-black tracking-widest">Tentang Kami</h3>
        <div class="w-16 h-[2px] bg-black/20 mx-auto mt-4 mb-6"></div>
        <p class="text-black leading-relaxed md:leading-loose text-sm md:text-base font-medium">
            Lorem ipsum dolor sit amet, consectetur adipiscing elit. Phasellus accumsan libero id orci elementum, convallis ac sed magna. Nam vulputate, nisi non mattis eleifend, neque dui auctor libero, vel luctus ex nec elit.
        </p>
    </div>
</section>

{{-- 3. CARD SECTION DENGAN BG GELAP --}}
<section class="relative py-24 px-6 md:px-16 lg:px-24 bg-[url('{{ asset('images/monika-grabkowska-P1aohbiT-EY-unsplash.jpg') }}')] bg-cover bg-center overflow-hidden">
    <!-- Overlay gelap agar gambar background lebih redup (sesuai mockup) -->
    <div class="absolute inset-0 bg-slate-900/80 mix-blend-multiply"></div>
    
    <div class="relative z-10 max-w-[1400px] mx-auto">
        {{-- Di mobile jadi horizontal scroll (saf), di desktop jadi grid biasa --}}
        <div class="flex flex-nowrap md:grid md:grid-cols-2 lg:grid-cols-4 gap-6 mt-8 overflow-x-auto pb-8 snap-x snap-mandatory hide-scroll">
            @foreach($cards as $index => $card)
            <div class="w-[85vw] max-w-[300px] md:w-auto flex-shrink-0 snap-center bg-white px-6 pt-16 pb-10 rounded-[20px] text-center relative mt-12 shadow-2xl transition-transform hover:-translate-y-4 duration-500" data-aos="fade-up" data-aos-delay="{{ $index * 150 }}">
                <!-- Gambar makanan menonjol (overlap) ke atas -->
                <div class="absolute -top-14 left-1/2 -translate-x-1/2 w-28 h-28 border-[6px] border-white rounded-full overflow-hidden shadow-lg bg-white">
                    <img src="{{ asset($card['img']) }}" class="w-full h-full object-cover">
                </div>
                <h4 class="font-black text-lg mb-3 uppercase text-black">Lorem Ipsum</h4>
                <p class="text-gray-700 text-xs leading-relaxed font-medium whitespace-normal">
                    Lorem ipsum dolor sit amet, consectetur adipiscing elit. Phasellus ac sem in nulla convallis aliquet commodo.
                </p>
            </div>
            @endforeach
        </div>
    </div>
</section>

{{-- 4. BERITA KAMI --}}
<section class="py-24 max-w-[1400px] mx-auto px-6 md:px-16 lg:px-24 bg-gray-50/50">
    <div class="text-center mb-16">
        <h3 class="text-xl md:text-2xl font-black uppercase text-black tracking-widest">Berita Kami</h3>
    </div>
    
    <div class="flex flex-col lg:flex-row gap-8">
        {{-- Kiri: 1 Kartu Besar --}}
        <div class="w-full lg:w-1/2 bg-white rounded-xl shadow-sm border border-gray-100 flex flex-col overflow-hidden group" data-aos="fade-right">
            @if($mainNews)
                <div class="h-64 sm:h-80 lg:h-96 w-full overflow-hidden">
                    <img src="{{ asset('storage/' . $mainNews->image) }}" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-1000">
                </div>
                <div class="p-8 flex-grow flex flex-col justify-center">
                    <h4 class="text-2xl font-black uppercase mb-4 text-black leading-tight">{{ $mainNews->title }}</h4>
                    <p class="text-gray-700 text-sm leading-relaxed mb-6">
                        {{ Str::limit($mainNews->content, 200) }}
                    </p>
                    <div class="mt-auto flex justify-between items-center">
                        <a href="{{ url('/berita') }}" class="read-more hover:tracking-widest transition-all">Baca selengkapnya</a>
                        <span class="text-gray-300 tracking-widest">...</span>
                    </div>
                </div>
            @else
                <div class="p-8 flex-grow flex flex-col justify-center text-center text-gray-500">
                    Belum ada berita terbaru.
                </div>
            @endif
        </div>

        {{-- Kanan: Grid 2x2 (4 Kartu Kecil) --}}
        <div class="w-full lg:w-1/2 grid grid-cols-1 sm:grid-cols-2 gap-6" data-aos="fade-left">
            @foreach($otherNews as $index => $item)
            <div class="bg-white border border-gray-100 rounded-xl flex flex-col overflow-hidden shadow-sm group hover:shadow-xl transition-shadow duration-500">
                <div class="h-40 w-full overflow-hidden">
                    <img src="{{ asset('storage/' . $item->image) }}" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-700">
                </div>
                <div class="p-5 flex-grow flex flex-col">
                    <h5 class="font-black text-sm uppercase mb-3 text-black line-clamp-2 min-h-[40px]">{{ $item->title }}</h5>
                    <p class="text-xs text-gray-700 mb-4 line-clamp-3 leading-relaxed">
                        {{ Str::limit($item->content, 100) }}
                    </p>
                    <div class="mt-auto flex justify-between items-center pt-2">
                        <a href="{{ url('/berita') }}" class="read-more hover:tracking-widest transition-all">Baca selengkapnya</a>
                        <span class="text-gray-300 tracking-widest">...</span>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>

{{-- 5. GALERI --}}
<section class="py-24 max-w-[1400px] mx-auto px-6 md:px-16 lg:px-24">
    <div class="text-center mb-12">
        <h3 class="text-xl md:text-2xl font-black uppercase text-black tracking-widest">Galeri Kami</h3>
    </div>
    
    <div class="grid grid-cols-2 md:grid-cols-3 gap-4 md:gap-6 mb-12">
        @forelse($recentGalleries as $index => $gallery)
        <div class="overflow-hidden rounded-2xl shadow-sm aspect-square bg-gray-100 group relative" data-aos="zoom-in" data-aos-delay="{{ $index * 100 }}">
            <img src="{{ asset('storage/galeri/' . $gallery->foto) }}" class="w-full h-full object-cover group-hover:scale-110 transition duration-500">
            <div class="absolute inset-0 bg-black/60 opacity-0 group-hover:opacity-100 transition-opacity flex items-center justify-center p-4 text-center">
                <span class="text-white font-bold uppercase text-xs tracking-widest">{{ $gallery->judul }}</span>
            </div>
        </div>
        @empty
        <div class="col-span-full text-center py-10 text-gray-500">
            Belum ada galeri.
        </div>
        @endforelse
    </div>
    
    <div class="text-center">
        <a href="{{ url('/galeri') }}" class="black-btn inline-block rounded-md">
            Lihat Lebih Banyak
        </a>
    </div>
</section>

{{-- TOMBOL LOGIN --}}
@guest
<div class="floating-login">
    <a href="{{ route('login') }}"
        class="flex items-center gap-3 bg-black text-white px-6 py-3 shadow-2xl hover:bg-gray-800 transition-all rounded-full">
        <i class="bi bi-person-fill"></i>
        <span class="text-xs font-black uppercase">Login</span>
    </a>
</div>
@endguest

<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
@endsection
