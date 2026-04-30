@extends('layouts.app')

@section('title', 'Login - Tasty Food')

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
        <div class="px-8 pt-12 pb-6 text-center">
            <h1 class="text-3xl font-black uppercase tracking-tighter text-black mb-2">Tasty<span class="text-[#f53003]">Food</span></h1>
            <h2 class="text-xl font-bold text-gray-900 mb-1 mt-4">Selamat Datang</h2>
            <p class="text-gray-500 text-sm font-medium">Silakan masuk ke akun Tasty Food Anda</p>
        </div>

        {{-- Form Section --}}
        <div class="px-8 pb-12">
            @if ($errors->any())
                <div class="mb-6 p-4 rounded-xl bg-red-50 text-red-600 text-sm border border-red-100 flex items-start gap-3">
                    <i class="bi bi-exclamation-circle-fill mt-0.5"></i>
                    <span>{{ $errors->first() }}</span>
                </div>
            @endif

            @if (session('success'))
                <div class="mb-6 p-4 rounded-xl bg-green-50 text-green-600 text-sm border border-green-100 flex items-start gap-3">
                    <i class="bi bi-check-circle-fill mt-0.5"></i>
                    <span>{{ session('success') }}</span>
                </div>
            @endif

            <form action="{{ route('login.post') }}" method="POST" class="space-y-5">
                @csrf
                <div>
                    <label class="block text-[12px] font-bold text-gray-700 mb-2">Email</label>
                    <div class="relative group">
                        <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none transition-colors group-focus-within:text-black">
                            <i class="bi bi-envelope text-gray-400 group-focus-within:text-black transition-colors"></i>
                        </div>
                        <input type="email" name="email" value="{{ old('email', 'admin@tastyfood.com') }}" class="w-full pl-11 pr-4 py-3.5 bg-gray-50 border border-gray-200 rounded-xl focus:bg-white focus:ring-2 focus:ring-black focus:border-black outline-none transition-all text-sm font-medium" placeholder="nama@email.com">
                    </div>
                </div>

                <div>
                    <div class="flex items-center justify-between mb-2">
                        <label class="block text-[12px] font-bold text-gray-700">Password</label>
                        <a href="#" class="text-[11px] font-bold text-[#f53003] hover:text-red-700 transition-colors uppercase tracking-widest">Lupa Password?</a>
                    </div>
                    <div class="relative group">
                        <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none transition-colors group-focus-within:text-black">
                            <i class="bi bi-lock text-gray-400 group-focus-within:text-black transition-colors"></i>
                        </div>
                        <input type="password" name="password" value="password" class="w-full pl-11 pr-4 py-3.5 bg-gray-50 border border-gray-200 rounded-xl focus:bg-white focus:ring-2 focus:ring-black focus:border-black outline-none transition-all text-sm font-medium" placeholder="••••••••">
                    </div>
                </div>

                <div class="pt-4">
                    <button type="submit" class="w-full bg-black text-white py-4 rounded-xl text-sm font-bold tracking-widest hover:bg-gray-800 hover:-translate-y-0.5 active:translate-y-0 transition-all duration-200 shadow-lg shadow-black/20 flex items-center justify-center gap-2">
                        Masuk
                    </button>
                </div>
            </form>

            <div class="relative my-8">
                <div class="absolute inset-0 flex items-center">
                    <div class="w-full border-t border-gray-100"></div>
                </div>
                <div class="relative flex justify-center text-[10px] font-bold uppercase tracking-widest">
                    <span class="px-4 bg-white text-gray-400">Atau masuk dengan</span>
                </div>
            </div>

            <a href="{{ route('google.login') }}" class="w-full flex items-center justify-center gap-3 bg-white border-2 border-gray-100 text-gray-700 py-3.5 rounded-xl text-sm font-bold hover:bg-gray-50 hover:border-gray-200 transition-all duration-200 hover:-translate-y-0.5 shadow-sm">
                <svg class="w-5 h-5" viewBox="0 0 24 24">
                    <path d="M22.56 12.25c0-.78-.07-1.53-.2-2.25H12v4.26h5.92c-.26 1.37-1.04 2.53-2.21 3.31v2.77h3.57c2.08-1.92 3.28-4.74 3.28-8.09z" fill="#4285F4"/>
                    <path d="M12 23c2.97 0 5.46-.98 7.28-2.66l-3.57-2.77c-.98.66-2.23 1.06-3.71 1.06-2.86 0-5.29-1.93-6.16-4.53H2.18v2.84C3.99 20.53 7.7 23 12 23z" fill="#34A853"/>
                    <path d="M5.84 14.09c-.22-.66-.35-1.36-.35-2.09s.13-1.43.35-2.09V7.07H2.18C1.43 8.55 1 10.22 1 12s.43 3.45 1.18 4.93l3.66-2.84z" fill="#FBBC05"/>
                    <path d="M12 5.38c1.62 0 3.06.56 4.21 1.64l3.15-3.15C17.45 2.09 14.97 1 12 1 7.7 1 3.99 3.47 2.18 7.07l3.66 2.84c.87-2.6 3.3-4.53 6.16-4.53z" fill="#EA4335"/>
                </svg>
                Google
            </a>

            <p class="mt-8 text-center text-[13px] font-medium text-gray-500">
                Belum punya akun? <a href="{{ route('register') }}" class="text-[#f53003] font-bold hover:underline">Daftar sekarang</a>
            </p>
        </div>
    </div>
</div>
@endsection
