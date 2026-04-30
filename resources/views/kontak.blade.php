@extends('layouts.app')

@section('title', 'Kontak - Tasty Food')

@section('content')
    <section class="relative h-[350px] flex items-center px-10 mb-20">
        <div class="absolute inset-0 z-0">
            <img src="{{ asset('images/monika-grabkowska-P1aohbiT-EY-unsplash.jpg') }}" 
             class="absolute inset-0 w-full h-full object-cover" alt="Banner">
        </div>
        <div class="w-full px-12 relative z-10" data-aos="fade-right">
            <h1 class="text-5xl font-black text-white uppercase tracking-tighter italic">Kontak Kami</h1>
        </div>
    </section>

    <section class="py-10 px-10 max-w-7xl mx-auto" data-aos="fade-up">
        <h2 class="text-2xl font-black uppercase mb-10 tracking-tight">Kontak Kami</h2>
        
        @if (session('success'))
            <div class="mb-8 p-4 rounded-xl bg-green-50 text-green-600 text-sm border border-green-100 flex items-start gap-3">
                <i class="bi bi-check-circle-fill mt-0.5"></i>
                <span>{{ session('success') }}</span>
            </div>
        @endif
        @if ($errors->any())
            <div class="mb-8 p-4 rounded-xl bg-red-50 text-red-600 text-sm border border-red-100">
                <ul class="list-disc list-inside">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif
        
        <form action="{{ route('contact.store') }}" method="POST" class="grid grid-cols-1 md:grid-cols-2 gap-6">
            @csrf
            <div class="space-y-4">
                <input type="text" name="subject" placeholder="Subject" class="w-full border-2 border-gray-100 rounded-xl px-5 py-4 focus:border-black outline-none transition text-sm font-light" required>
                <input type="text" name="name" placeholder="Name" class="w-full border-2 border-gray-100 rounded-xl px-5 py-4 focus:border-black outline-none transition text-sm font-light" required>
                <input type="email" name="email" placeholder="Email" class="w-full border-2 border-gray-100 rounded-xl px-5 py-4 focus:border-black outline-none transition text-sm font-light" required>
            </div>
            
            <div>
                <textarea name="message" placeholder="Message" class="w-full h-full border-2 border-gray-100 rounded-xl px-5 py-4 focus:border-black outline-none transition text-sm font-light min-h-[180px]" required></textarea>
            </div>
            
            <div class="md:col-span-2">
                <button type="submit" class="w-full bg-black text-white font-bold uppercase py-4 rounded-xl tracking-[0.4em] hover:bg-gray-800 transition shadow-lg text-xs">
                    Kirim Pesan
                </button>
            </div>
        </form>
    </section>

    <section class="py-12 md:py-24 bg-white px-4 md:px-10">
        <div class="max-w-7xl mx-auto grid grid-cols-3 gap-2 md:gap-16 text-center">
            {{-- EMAIL --}}
            <a href="mailto:tastyfood@gmail.com" class="flex flex-col items-center group transition-transform hover:scale-105" data-aos="zoom-in" data-aos-delay="0">
                <div class="w-12 h-12 md:w-20 md:h-20 bg-black rounded-full flex items-center justify-center mb-3 md:mb-6 shadow-2xl p-3 md:p-0 group-hover:bg-orange-500 transition-colors">
                     <img src="{{ asset('images/Group 66@2x.png') }}" alt="Email Icon" class="w-full h-full object-contain md:w-auto md:h-auto">
                </div>
                <h4 class="font-black uppercase mb-1 md:mb-2 tracking-widest text-[9px] md:text-sm text-black">Email</h4>
                <p class="text-gray-500 text-[8px] md:text-xs italic break-words w-full group-hover:text-orange-500 transition-colors">tastyfood@<br class="md:hidden">gmail.com</p>
            </a>
            
            {{-- PHONE / WHATSAPP --}}
            <a href="https://wa.me/6289528446317" target="_blank" class="flex flex-col items-center group transition-transform hover:scale-105" data-aos="zoom-in" data-aos-delay="100">
                <div class="w-12 h-12 md:w-20 md:h-20 bg-black rounded-full flex items-center justify-center mb-3 md:mb-6 shadow-2xl p-3 md:p-0 group-hover:bg-green-500 transition-colors">
                    <img src="{{ asset('images/Group 67@2x.png') }}" alt="Phone Icon" class="w-full h-full object-contain md:w-auto md:h-auto">
                </div>
                <h4 class="font-black uppercase mb-1 md:mb-2 tracking-widest text-[9px] md:text-sm text-black">WhatsApp</h4>
                <p class="text-gray-500 text-[8px] md:text-xs italic break-words w-full group-hover:text-green-500 transition-colors">+62 8952<br class="md:hidden">8446317</p>
            </a>
            
            {{-- LOCATION --}}
            <div id="btn-location" class="flex flex-col items-center cursor-pointer group transition-transform hover:scale-105" data-aos="zoom-in" data-aos-delay="200">
                <div class="w-12 h-12 md:w-20 md:h-20 bg-black rounded-full flex items-center justify-center mb-3 md:mb-6 shadow-2xl p-3 md:p-0 group-hover:bg-blue-500 transition-colors">
                    <img src="{{ asset('images/Group 68@2x.png') }}" alt="Location Icon" class="w-full h-full object-contain md:w-auto md:h-auto">
                </div>
                <h4 class="font-black uppercase mb-1 md:mb-2 tracking-widest text-[9px] md:text-sm text-black">Location</h4>
                <p class="text-gray-500 text-[8px] md:text-xs italic break-words w-full px-1 group-hover:text-blue-500 transition-colors italic">Jl. Terusan Mars<br class="md:hidden">Utara III</p>
            </div>
        </div>
    </section>

    <section class="px-10 pb-32" data-aos="zoom-in">
        <div class="max-w-7xl mx-auto rounded-[40px] overflow-hidden shadow-2xl h-[450px] border-[10px] border-white relative">
            <iframe 
                id="main-maps"
                src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d126748.56347862248!2d107.5731164!3d-6.9034443!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e68e63982510777%3A0x1461f005c10fa32d!2sBandung%2C%20Kota%20Bandung%2C%20Jawa%20Barat!5e0!3m2!1sid!2sid!4v1700000000000" 
                width="100%" 
                height="100%" 
                style="border:0;" 
                allowfullscreen="" 
                loading="lazy" 
                referrerpolicy="no-referrer-when-downgrade">
            </iframe>
        </div>
    </section>

    <script>
        const btnLocation = document.getElementById('btn-location');
        const mainMaps = document.getElementById('main-maps');

        // Link lokasi CyberLabs
        const cyberLabsUrl = "https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3960.558830113885!2d107.66173497448234!3d-6.943211367965742!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e68e7df07279321%3A0x69680327f12e84!2sCyberLabs%20-%20Digital%20Marketing%20Company%20%26%20Software%20Developer!5e0!3m2!1sid!2sid!4v1711424177265!5m2!1sid!2sid";
        
        // Link lokasi default (Bandung)
        const defaultUrl = "https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d126748.56347862248!2d107.5731164!3d-6.9034443!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e68e63982510777%3A0x1461f005c10fa32d!2sBandung%2C%20Kota%20Bandung%2C%20Jawa%20Barat!5e0!3m2!1sid!2sid!4v1700000000000";

        btnLocation.addEventListener('click', function() {
            // Cek jika peta sekarang sudah CyberLabs, kita balikkan ke default (toggle)
            // Atau jika hanya ingin sekali klik langsung berubah selamanya:
            if (mainMaps.src !== cyberLabsUrl) {
                mainMaps.src = cyberLabsUrl;
            } else {
                mainMaps.src = defaultUrl;
            }
        });
    </script>
@endsection
