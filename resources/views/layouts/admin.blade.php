<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard | Tasty Food</title>
    
    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    
    <style>
        body { font-family: 'Poppins', sans-serif; overflow: hidden; }
        [x-cloak] { display: none !important; }
        
        /* Premium Page Entry Animation */
        @keyframes page-reveal {
            0% { opacity: 0; transform: translateY(30px) scale(0.98); filter: blur(10px); }
            100% { opacity: 1; transform: translateY(0) scale(1); filter: blur(0); }
        }
        
        .animate-reveal {
            animation: page-reveal 1s cubic-bezier(0.2, 0.8, 0.2, 1) forwards;
        }

        /* Preloader Styles */
        #preloader {
            position: fixed;
            inset: 0;
            background: #fff;
            display: flex;
            align-items: center;
            justify-content: center;
            z-index: 9999;
            transition: opacity 0.8s ease-out, visibility 0.8s;
        }
        
        .loader-dot {
            width: 12px;
            height: 12px;
            background: #f97316;
            border-radius: 50%;
            margin: 0 4px;
            animation: bounce 0.6s infinite alternate;
        }
        
        .loader-dot:nth-child(2) { animation-delay: 0.2s; }
        .loader-dot:nth-child(3) { animation-delay: 0.4s; }
        
        @keyframes bounce {
            to { transform: translateY(-16px); opacity: 0.5; }
        }

        .loaded #preloader {
            opacity: 0;
            visibility: hidden;
        }
        
        .loaded body { overflow: auto; }
    </style>
</head>
<body class="bg-gray-50" x-data="{ sidebarOpen: false }">
    {{-- Premium Preloader --}}
    <div id="preloader">
        <div class="flex flex-col items-center gap-6">
            <div class="flex">
                <div class="loader-dot"></div>
                <div class="loader-dot"></div>
                <div class="loader-dot"></div>
            </div>
            <p class="text-[10px] font-black text-gray-400 uppercase tracking-[0.4em] animate-pulse">Initializing Dashboard</p>
        </div>
    </div>

    <div class="flex min-h-screen overflow-hidden">
        
        {{-- Mobile sidebar backdrop --}}
        <div x-show="sidebarOpen" class="fixed inset-0 z-40 bg-gray-900/50 lg:hidden" x-transition.opacity @click="sidebarOpen = false"></div>

        {{-- Sidebar Wrapper --}}
        <div :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full'" class="fixed inset-y-0 left-0 z-50 w-64 transition-transform duration-300 ease-in-out lg:translate-x-0 lg:static lg:inset-auto h-full bg-white shadow-xl lg:shadow-none">
            @include('layouts.partials.sidebar')
        </div>

        {{-- Content Area --}}
        <main class="flex-1 flex flex-col min-w-0 h-screen overflow-y-auto bg-[#fafafa]">
            <header class="bg-white/80 backdrop-blur-xl border-b border-gray-100/50 h-24 min-h-[6rem] flex items-center justify-between px-6 sm:px-10 sticky top-0 z-30 shadow-[0_10px_40px_rgba(0,0,0,0.01)]">
                <div class="flex items-center gap-5">
                    {{-- Hamburger Button --}}
                    <button @click="sidebarOpen = true" class="lg:hidden w-10 h-10 flex items-center justify-center bg-gray-50 rounded-xl text-gray-500 hover:text-orange-500 hover:bg-orange-50 focus:outline-none transition-colors shadow-sm">
                        <i class="bi bi-list text-2xl"></i>
                    </button>
                    <h2 class="text-xl font-black text-gray-900 tracking-tight hidden sm:block">@yield('page_title')</h2>
                </div>

                <div class="flex items-center gap-4 md:gap-8">
                    {{-- Tautan Web Depan --}}
                    <a href="{{ url('/home') }}" class="group flex items-center gap-2 px-4 py-2 bg-gray-50 hover:bg-orange-50 rounded-xl text-[10px] md:text-xs font-black text-gray-500 hover:text-orange-600 transition-all duration-300 uppercase tracking-widest shadow-sm">
                        <span class="hidden sm:inline">Web Depan</span>
                        <i class="bi bi-arrow-up-right group-hover:translate-x-0.5 group-hover:-translate-y-0.5 transition-transform"></i>
                    </a>

                    <div class="h-8 w-[1px] bg-gradient-to-b from-transparent via-gray-200 to-transparent"></div>

                    {{-- User Profile Dropdown --}}
                    @auth
                    <div class="relative" x-data="{ open: false }">
                        <button @click="open = !open" @click.away="open = false" class="flex items-center gap-4 focus:outline-none group">
                            <div class="text-right hidden sm:block">
                                <p class="text-sm font-black text-gray-900 leading-none group-hover:text-orange-500 transition-colors">{{ Auth::user()->name }}</p>
                                <p class="text-[10px] text-gray-400 mt-1.5 uppercase font-bold tracking-widest">
                                    {{ Auth::user()->role == 'admin' ? 'Administrator' : 'Tasty Member' }}
                                </p>
                            </div>
                            <div class="w-12 h-12 rounded-2xl flex items-center justify-center text-white font-black text-lg shadow-[0_8px_20px_-6px_rgba(249,115,22,0.6)] group-hover:scale-110 group-hover:rotate-3 transition-all duration-300 ring-4 ring-white overflow-hidden bg-gradient-to-br from-orange-500 to-orange-400">
                                @if(Auth::user()->profile_photo)
                                    <img src="{{ asset('storage/' . Auth::user()->profile_photo) }}" alt="Avatar" class="w-full h-full object-cover">
                                @else
                                    {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                                @endif
                            </div>
                        </button>

                        <div x-show="open" 
                             x-cloak
                             x-transition:enter="transition ease-out duration-200"
                             x-transition:enter-start="transform opacity-0 scale-95 translate-y-4"
                             x-transition:enter-end="transform opacity-100 scale-100 translate-y-0"
                             x-transition:leave="transition ease-in duration-150"
                             x-transition:leave-start="transform opacity-100 scale-100 translate-y-0"
                             x-transition:leave-end="transform opacity-0 scale-95 translate-y-4"
                             class="absolute right-0 mt-4 w-56 bg-white rounded-2xl shadow-[0_20px_60px_-15px_rgba(0,0,0,0.1)] border border-gray-100/50 p-2 z-50">
                            
                            <div class="px-4 py-3 border-b border-gray-50 mb-2">
                                <p class="text-[9px] font-black text-gray-400 uppercase tracking-widest">Akun Pengguna</p>
                            </div>

                            <a href="{{ route('admin.profile') }}" class="flex items-center gap-3 px-4 py-2.5 rounded-xl text-sm font-bold text-gray-600 hover:bg-orange-50 hover:text-orange-600 transition-all duration-300">
                                <i class="bi bi-person-fill text-lg"></i> Profil Saya
                            </a>

                            <div class="my-2 border-t border-gray-50"></div>

                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" class="w-full flex items-center gap-3 px-4 py-2.5 rounded-xl text-sm font-bold text-red-500 hover:bg-red-50 transition-all duration-300">
                                    <i class="bi bi-box-arrow-right text-lg"></i> Keluar / Logout
                                </button>
                            </form>
                        </div>
                    </div>
                    @endauth
                </div>
            </header>

            <div class="p-6 sm:p-10 animate-reveal">
                @yield('content')
            </div>
        </main>
    </div>

    <script>
        window.addEventListener('load', () => {
            document.documentElement.classList.add('loaded');
        });
    </script>
</body>
</html>
</html>
