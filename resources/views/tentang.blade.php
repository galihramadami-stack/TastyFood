@extends('layouts.app')

@section('title', 'Tentang Kami - Tasty Food')

@section('content')
    <header class="relative h-64 md:h-[400px] flex items-center px-8 md:px-16 lg:px-24 mb-12 md:mb-20 bg-gray-200 overflow-hidden">
    
    <div class="absolute inset-0 z-0">
        <img src="{{ asset('images/monika-grabkowska-P1aohbiT-EY-unsplash.jpg') }}" 
             class="absolute inset-0 w-full h-full object-cover" alt="Banner">
    </div>
    
    <div class="w-full relative z-10 text-center md:text-left" data-aos="fade-right">
        <h1 class="text-4xl md:text-6xl font-black text-white uppercase tracking-tighter italic">
            Tentang Kami
        </h1>
    </div>
</header>

    <main class="max-w-7xl mx-auto px-10 py-10 space-y-32">
        
        <section class="grid md:grid-cols-2 gap-16 items-center">
            <div data-aos="fade-up">
                <h2 class="text-4xl font-black uppercase mb-8 tracking-tight border-b-4 border-yellow-500 inline-block">Tasty Food</h2>
                <div class="text-sm text-gray-500 leading-relaxed space-y-6">
                    <p class="font-bold text-gray-900 text-lg">
                        Menyajikan kelezatan otentik dengan sentuhan modern di setiap piring.
                    </p>
                    <p>
                        Lorem ipsum dolor sit amet, consectetur adipiscing elit. Phasellus ornare, augue eu rutrum commodo, dui diam convallis arcu, eget consectetur ex sem eget lacus.
                    </p>
                </div>
            </div>
            <div class="flex gap-4 md:gap-6 mt-8 md:mt-0" data-aos="zoom-in" data-aos-delay="200">
                <img src="{{ asset('images/brooke-lark-oaz0raysASk-unsplash.jpg') }}" 
                     class="w-1/2 h-64 md:h-[450px] object-cover rounded-3xl md:rounded-[50px] shadow-xl md:shadow-2xl">
                <img src="{{ asset('images/sebastian-coman-photography-eBmyH7oO5wY-unsplash.jpg') }}" 
                     class="w-1/2 h-64 md:h-[450px] object-cover rounded-3xl md:rounded-[50px] shadow-xl md:shadow-2xl mt-8 md:mt-16">
            </div>
        </section>

        <section class="grid md:grid-cols-2 gap-10 md:gap-16 items-center bg-gray-50 rounded-3xl md:rounded-[60px] p-8 md:p-12">
            <div class="grid grid-cols-2 gap-4 md:gap-6 order-2 md:order-1" data-aos="fade-right">
                <img src="{{ asset('images/fathul-abrar-T-qI_MI2EMA-unsplash.jpg') }}" 
                     class="w-full h-40 md:h-64 object-cover rounded-2xl md:rounded-[40px] shadow-md md:shadow-lg">
                <img src="{{ asset('images/michele-blackwell-rAyCBQTH7ws-unsplash.jpg') }}" 
                     class="w-full h-40 md:h-64 object-cover rounded-2xl md:rounded-[40px] shadow-md md:shadow-lg mt-6 md:mt-8">
            </div>
            <div class="order-1 md:order-2" data-aos="fade-left">
                <h2 class="text-3xl md:text-4xl font-black uppercase mb-6 md:mb-8 tracking-tight">Visi</h2>
                <p class="text-lg text-gray-600 leading-loose italic font-light">
                    "Menjadi pelopor gaya hidup sehat melalui hidangan lezat yang diolah dengan bahan organik terbaik."
                </p>
            </div>
        </section>

        <section class="grid md:grid-cols-2 gap-10 md:gap-16 items-center pb-12 md:pb-20 mt-12 md:mt-0">
            <div data-aos="fade-up">
                <h2 class="text-3xl md:text-4xl font-black uppercase mb-6 md:mb-8 tracking-tight">Misi</h2>
                <p class="text-sm text-gray-500 leading-loose">
                    Kami berkomitmen untuk terus berinovasi dalam menciptakan menu-menu baru yang memanjakan lidah dan memberikan nutrisi seimbang.
                </p>
            </div>
            <div class="relative" data-aos="zoom-in" data-aos-delay="300">
                <img src="{{ asset('images/sanket-shah-SVA7TyHxojY-unsplash.jpg') }}" 
                     class="w-full h-64 md:h-[400px] object-cover rounded-3xl md:rounded-[60px] shadow-xl border-8 md:border-[15px] border-white">
            </div>
        </section>
    </main>
@endsection
