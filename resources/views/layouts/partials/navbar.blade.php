@if(!Request::is('login') && !Request::is('register'))
<nav id="main-nav" class="fixed top-0 left-0 w-full flex items-center px-6 py-6 md:px-16 lg:px-24 md:py-8 z-[100] bg-transparent transition-all duration-500" data-aos="fade-down">
    <div class="flex items-center justify-between w-full">
        
        {{-- 1. LOGO --}}
        <div id="nav-logo" class="{{ Request::is('berita', 'galeri','kontak','tentang', 'dashboard') ? 'text-white' : 'text-black' }} font-extrabold italic tracking-tighter text-xl md:text-2xl uppercase md:mr-16 transition-colors duration-500">
            TASTY FOOD
        </div>

        {{-- 2. MENU NAVIGASI (DI KIRI) --}}
        <div id="nav-menu" class="hidden md:flex items-center space-x-10 text-xs font-bold uppercase tracking-[0.2em] flex-1">
            @php 
                $links = ['home', 'tentang', 'berita', 'galeri', 'kontak']; 
                $isDarkPage = Request::is('berita', 'galeri', 'kontak','tentang', 'dashboard');
            @endphp
            
            @foreach($links as $link)
                @php
                    $isActive = Request::is($link) || (Request::is('/') && $link == 'home');
                    $baseTextColor = $isDarkPage ? 'text-white' : 'text-black';
                    $finalColor = $isActive ? $baseTextColor : ($isDarkPage ? 'text-white/50' : 'text-black/40');
                @endphp

                <a href="{{ url('/'.$link) }}" 
                   class="nav-link-item {{ $finalColor }} {{ $isActive ? 'border-b-2' : '' }} {{ $isDarkPage ? 'border-white' : 'border-black' }} pb-1 hover:text-opacity-100 transition-all duration-300 no-underline">
                   {{ ucfirst($link) }}
                </a>
            @endforeach
        </div>

        {{-- 3. PROFILE AREA (DI KANAN POJOK) --}}
        <div class="flex items-center md:border-l {{ $isDarkPage ? 'border-white/20' : 'border-black/10' }} md:pl-8 md:ml-4" id="nav-profile-border">
            @auth
                <div class="flex items-center gap-3 md:gap-6">
                    {{-- Tombol Dashboard Baru --}}
                    <a href="{{ url('/dashboard') }}" class="hidden sm:inline-block text-[10px] font-black {{ $isDarkPage ? 'text-white' : 'text-black' }} uppercase tracking-widest border border-current px-4 py-2 rounded-full hover:bg-orange-500 hover:border-orange-500 hover:text-white transition-all" id="btn-dashboard">
                        Dashboard
                    </a>

                    <div class="flex items-center gap-2 md:gap-3">
                        <div class="hidden sm:flex flex-col items-end leading-tight">
                            <span class="text-[10px] font-black {{ $isDarkPage ? 'text-white' : 'text-black' }} uppercase tracking-tighter" id="user-name-text">
                                {{ Auth::user()->name }}
                            </span>
                            {{-- Tombol Logout yang lebih rapi --}}
                            <form action="{{ route('logout') }}" method="POST" class="m-0 p-0 leading-none mt-1">
                                @csrf
                                <button type="submit" class="text-[9px] font-bold text-red-500 uppercase hover:text-red-700 transition-colors">
                                    <i class="bi bi-power"></i> Logout
                                </button>
                            </form>
                        </div>
                        {{-- Avatar Lingkaran --}}
                        <div class="w-8 h-8 md:w-10 md:h-10 {{ $isDarkPage ? 'bg-white text-black' : 'bg-black text-white' }} rounded-full flex items-center justify-center text-[10px] md:text-[11px] font-black shadow-lg border-2 {{ $isDarkPage ? 'border-white' : 'border-black' }}" id="user-avatar">
                            {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                        </div>
                        
                        {{-- Mobile Logout Icon --}}
                        <form action="{{ route('logout') }}" method="POST" class="m-0 p-0 sm:hidden ml-2">
                            @csrf
                            <button type="submit" class="text-red-500 hover:text-red-700 transition-colors">
                                <i class="bi bi-power text-lg"></i>
                            </button>
                        </form>
                    </div>
                </div>
            @endauth

            @guest
                <a href="{{ route('login') }}" 
                   id="btn-login"
                   class="{{ $isDarkPage ? 'bg-white text-black' : 'bg-black text-white' }} px-6 md:px-8 py-2 md:py-2.5 rounded-full text-[9px] md:text-[10px] font-black uppercase tracking-widest hover:bg-orange-500 hover:text-white transition-all shadow-md">
                    Login
                </a>
            @endguest

            {{-- Hamburger Button --}}
            <button id="hamburger-btn" class="ml-4 md:hidden text-2xl {{ $isDarkPage ? 'text-white' : 'text-black' }}">
                <i class="bi bi-list"></i>
            </button>
        </div>

    </div>

    {{-- MOBILE MENU --}}
    <div id="mobile-menu" class="hidden absolute top-full left-0 w-full bg-white shadow-xl flex-col items-center py-6 gap-4 border-t border-gray-100 z-[99]">
        @foreach($links as $link)
            <a href="{{ url('/'.$link) }}" class="text-black font-bold uppercase tracking-widest text-sm py-2">
                {{ ucfirst($link) }}
            </a>
        @endforeach
        @auth
            <a href="{{ url('/dashboard') }}" class="text-black font-bold uppercase tracking-widest text-sm py-2">Dashboard</a>
        @endauth
    </div>
</nav>

<style>
    /* Premium Glassmorphic Scroll Effect */
    .nav-scrolled {
        background: rgba(255, 255, 255, 0.8) !important;
        backdrop-filter: blur(20px) !important;
        -webkit-backdrop-filter: blur(20px) !important;
        padding-top: 1.5rem !important;
        padding-bottom: 1.5rem !important;
        box-shadow: 0 10px 40px rgba(0,0,0,0.05);
        border-bottom: 1px solid rgba(255, 255, 255, 0.3);
    }
    
    .nav-scrolled #nav-logo, 
    .nav-scrolled .nav-link-item,
    .nav-scrolled #user-name-text,
    .nav-scrolled #hamburger-btn {
        color: #000 !important;
    }

    .nav-scrolled .nav-link-item {
        border-color: #000 !important;
    }

    .nav-scrolled #nav-profile-border {
        border-color: rgba(0,0,0,0.1) !important;
    }

    .nav-scrolled #btn-dashboard,
    .nav-scrolled #btn-login {
        background: #000 !important;
        color: #fff !important;
    }

    .nav-scrolled #user-avatar {
        background: #000 !important;
        color: #fff !important;
        border-color: #000 !important;
    }
</style>

<script>
    document.addEventListener('scroll', function() {
        const nav = document.getElementById('main-nav');
        if (window.scrollY > 50) {
            nav.classList.add('nav-scrolled');
        } else {
            nav.classList.remove('nav-scrolled');
        }
    });
</script>
@endif
