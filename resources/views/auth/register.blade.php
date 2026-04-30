@extends('layouts.app')

@section('title', 'Daftar - Tasty Food')

@section('content')
<div class="min-h-screen flex items-center justify-center relative font-sans py-10 px-4">
    {{-- Background Image --}}
    <div class="fixed inset-0 z-0">
        <img src="{{ asset('images/fathul-abrar-T-qI_MI2EMA-unsplash.jpg') }}" alt="Background" class="absolute inset-0 w-full h-full object-cover scale-105">
        <div class="absolute inset-0 bg-gradient-to-br from-black/80 via-black/60 to-black/90"></div>
    </div>

    {{-- Centered Premium Card --}}
    <div class="relative z-10 w-full max-w-[420px] bg-white rounded-3xl shadow-[0_30px_60px_-15px_rgba(0,0,0,0.5)] overflow-hidden my-auto">
        
        {{-- Card Header --}}
        <div class="px-8 pt-10 pb-4 text-center">
            <h1 class="text-3xl font-black uppercase tracking-tighter text-black mb-2">Tasty<span class="text-[#f53003]">Food</span></h1>
            <h2 class="text-xl font-bold text-gray-900 mb-1 mt-4">Buat Akun</h2>
            <p class="text-gray-500 text-sm font-medium">Mulai petualangan kuliner Anda</p>
        </div>

        {{-- Form Section --}}
        <div class="px-8 pb-10">
            @if ($errors->any())
                <div class="mb-6 p-4 rounded-xl bg-red-50 text-red-600 text-sm border border-red-100">
                    <ul class="list-disc list-inside">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('register.post') }}" method="POST" class="space-y-4">
                @csrf
                <div>
                    <label class="block text-[12px] font-bold text-gray-700 mb-2">Nama Lengkap</label>
                    <div class="relative group">
                        <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none transition-colors group-focus-within:text-black">
                            <i class="bi bi-person text-gray-400 group-focus-within:text-black transition-colors"></i>
                        </div>
                        <input type="text" name="name" value="{{ old('name') }}" class="w-full pl-11 pr-4 py-3 bg-gray-50 border border-gray-200 rounded-xl focus:bg-white focus:ring-2 focus:ring-black focus:border-black outline-none transition-all text-sm font-medium" placeholder="Nama Anda" required>
                    </div>
                </div>

                <div>
                    <label class="block text-[12px] font-bold text-gray-700 mb-2">Email</label>
                    <div class="relative group">
                        <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none transition-colors group-focus-within:text-black">
                            <i class="bi bi-envelope text-gray-400 group-focus-within:text-black transition-colors"></i>
                        </div>
                        <input type="email" name="email" value="{{ old('email') }}" class="w-full pl-11 pr-4 py-3 bg-gray-50 border border-gray-200 rounded-xl focus:bg-white focus:ring-2 focus:ring-black focus:border-black outline-none transition-all text-sm font-medium" placeholder="nama@email.com" required>
                    </div>
                </div>

                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-[12px] font-bold text-gray-700 mb-2">Password</label>
                        <div class="relative group">
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none transition-colors group-focus-within:text-black">
                                <i class="bi bi-lock text-gray-400 group-focus-within:text-black transition-colors"></i>
                            </div>
                            <input type="password" name="password" class="w-full pl-9 pr-3 py-3 bg-gray-50 border border-gray-200 rounded-xl focus:bg-white focus:ring-2 focus:ring-black focus:border-black outline-none transition-all text-sm font-medium" placeholder="••••••••" required>
                        </div>
                    </div>
                    <div>
                        <label class="block text-[12px] font-bold text-gray-700 mb-2">Konfirmasi</label>
                        <div class="relative group">
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none transition-colors group-focus-within:text-black">
                                <i class="bi bi-lock-fill text-gray-400 group-focus-within:text-black transition-colors"></i>
                            </div>
                            <input type="password" name="password_confirmation" class="w-full pl-9 pr-3 py-3 bg-gray-50 border border-gray-200 rounded-xl focus:bg-white focus:ring-2 focus:ring-black focus:border-black outline-none transition-all text-sm font-medium" placeholder="••••••••" required>
                        </div>
                    </div>
                </div>

                <div class="pt-4">
                    <button type="submit" class="w-full bg-black text-white py-4 rounded-xl text-sm font-bold tracking-widest hover:bg-gray-800 hover:-translate-y-0.5 active:translate-y-0 transition-all duration-200 shadow-lg shadow-black/20 flex items-center justify-center gap-2">
                        Daftar Sekarang <i class="bi bi-arrow-right"></i>
                    </button>
                </div>
            </form>

            <p class="mt-8 text-center text-[13px] font-medium text-gray-500">
                Sudah punya akun? <a href="{{ route('login') }}" class="text-[#f53003] font-bold hover:underline">Masuk di sini</a>
            </p>
        </div>
    </div>
</div>
@endsection
