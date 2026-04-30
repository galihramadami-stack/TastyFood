<aside class="w-[280px] bg-gradient-to-b from-orange-50/80 to-white flex flex-col sticky top-0 h-screen border-r border-orange-100 shadow-[10px_0_40px_rgba(249,115,22,0.05)] z-50">
    {{-- Logo Section --}}
    <div class="h-24 flex items-center px-8 mb-4 relative overflow-hidden border-b border-orange-100/50">
        <div class="absolute inset-0 bg-gradient-to-b from-orange-100/50 to-transparent"></div>
        <div class="flex items-center gap-4 relative z-10 w-full group cursor-pointer">
            <div class="w-12 h-12 bg-gradient-to-br from-orange-500 to-orange-400 rounded-2xl flex items-center justify-center shadow-[0_8px_20px_-6px_rgba(249,115,22,0.5)] border border-orange-300 transform group-hover:rotate-[15deg] group-hover:scale-110 transition-all duration-500 ease-out ring-2 ring-white">
                <i class="bi bi-fire text-white text-2xl drop-shadow-sm"></i>
            </div>
            <div class="flex flex-col">
                <h1 class="text-2xl font-black tracking-tighter uppercase leading-none text-gray-900 group-hover:text-orange-600 transition-colors">
                    TASTY<span class="text-orange-500">FOOD</span>
                </h1>
                <div class="flex items-center mt-1.5">
                    <span class="w-1.5 h-1.5 rounded-full bg-green-500 mr-2 animate-pulse shadow-[0_0_5px_rgba(34,197,94,0.5)]"></span>
                    <p class="text-[9px] text-orange-600/80 uppercase tracking-widest font-black">
                        {{ auth()->user()->role == 'admin' ? 'Premium Admin' : 'User Member' }}
                    </p>
                </div>
            </div>
        </div>
    </div>
    
    {{-- Navigation --}}
    <div class="flex-1 overflow-y-auto hide-scroll px-5">
        <nav class="space-y-2 pb-8">
            <a href="{{ route('dashboard') }}" 
               class="group flex items-center gap-4 px-4 py-3.5 rounded-2xl relative overflow-hidden transition-all duration-300 {{ Request::is('dashboard') ? 'bg-gradient-to-r from-orange-500 via-orange-500 to-orange-400 text-white shadow-[0_8px_20px_-6px_rgba(249,115,22,0.6)] font-bold transform hover:-translate-y-0.5' : 'hover:bg-orange-100/60 text-gray-600 font-medium' }}">
                @if(!Request::is('dashboard'))
                    <div class="absolute left-0 top-1/2 -translate-y-1/2 w-1 h-0 bg-orange-500 rounded-r-full opacity-0 group-hover:h-8 group-hover:opacity-100 transition-all duration-300 ease-out"></div>
                @else
                    <div class="absolute inset-0 bg-white/20 opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
                @endif
                
                <div class="flex items-center justify-center relative z-10">
                    <i class="bi bi-grid-1x2-fill text-xl {{ Request::is('dashboard') ? 'text-white drop-shadow-md' : 'text-orange-400 group-hover:text-orange-600 group-hover:rotate-6 group-hover:scale-110' }} transition-all duration-300"></i>
                </div>
                <span class="text-sm tracking-wide relative z-10 {{ Request::is('dashboard') ? '' : 'group-hover:translate-x-1 group-hover:text-gray-900' }} transition-transform duration-300">Dashboard</span>
            </a>

            @if(auth()->user()->role == 'admin')
                <div class="pt-8 pb-3 px-2 flex items-center gap-3">
                    <p class="text-[10px] text-orange-400/80 uppercase font-black tracking-widest">Main Menu</p>
                    <div class="h-[1px] flex-1 bg-gradient-to-r from-orange-200/50 to-transparent"></div>
                </div>

                <a href="{{ route('berita.index') }}" 
                   class="group flex items-center gap-4 px-4 py-3.5 rounded-2xl relative overflow-hidden transition-all duration-300 {{ Request::is('dashboard/berita*') ? 'bg-gradient-to-r from-orange-500 via-orange-500 to-orange-400 text-white shadow-[0_8px_20px_-6px_rgba(249,115,22,0.6)] font-bold transform hover:-translate-y-0.5' : 'hover:bg-orange-100/60 text-gray-600 font-medium' }}">
                    @if(!Request::is('dashboard/berita*'))
                        <div class="absolute left-0 top-1/2 -translate-y-1/2 w-1 h-0 bg-orange-500 rounded-r-full opacity-0 group-hover:h-8 group-hover:opacity-100 transition-all duration-300 ease-out"></div>
                    @else
                        <div class="absolute inset-0 bg-white/20 opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
                    @endif
                    
                    <div class="flex items-center justify-center relative z-10">
                        <i class="bi bi-journal-text text-xl {{ Request::is('dashboard/berita*') ? 'text-white drop-shadow-md' : 'text-orange-400 group-hover:text-orange-600 group-hover:rotate-6 group-hover:scale-110' }} transition-all duration-300"></i>
                    </div>
                    <span class="text-sm tracking-wide relative z-10 {{ Request::is('dashboard/berita*') ? '' : 'group-hover:translate-x-1 group-hover:text-gray-900' }} transition-transform duration-300">Kelola Berita</span>
                </a>

                <a href="{{ route('galeri.index') }}" 
                   class="group flex items-center gap-4 px-4 py-3.5 rounded-2xl relative overflow-hidden transition-all duration-300 {{ Request::is('dashboard/galeri*') ? 'bg-gradient-to-r from-orange-500 via-orange-500 to-orange-400 text-white shadow-[0_8px_20px_-6px_rgba(249,115,22,0.6)] font-bold transform hover:-translate-y-0.5' : 'hover:bg-orange-100/60 text-gray-600 font-medium' }}">
                    @if(!Request::is('dashboard/galeri*'))
                        <div class="absolute left-0 top-1/2 -translate-y-1/2 w-1 h-0 bg-orange-500 rounded-r-full opacity-0 group-hover:h-8 group-hover:opacity-100 transition-all duration-300 ease-out"></div>
                    @else
                        <div class="absolute inset-0 bg-white/20 opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
                    @endif
                    
                    <div class="flex items-center justify-center relative z-10">
                        <i class="bi bi-images text-xl {{ Request::is('dashboard/galeri*') ? 'text-white drop-shadow-md' : 'text-orange-400 group-hover:text-orange-600 group-hover:rotate-6 group-hover:scale-110' }} transition-all duration-300"></i>
                    </div>
                    <span class="text-sm tracking-wide relative z-10 {{ Request::is('dashboard/galeri*') ? '' : 'group-hover:translate-x-1 group-hover:text-gray-900' }} transition-transform duration-300">Galeri Foto</span>
                </a>

                <a href="{{ route('admin.users') }}" 
                   class="group flex items-center gap-4 px-4 py-3.5 rounded-2xl relative overflow-hidden transition-all duration-300 {{ Request::is('dashboard/users*') ? 'bg-gradient-to-r from-orange-500 via-orange-500 to-orange-400 text-white shadow-[0_8px_20px_-6px_rgba(249,115,22,0.6)] font-bold transform hover:-translate-y-0.5' : 'hover:bg-orange-100/60 text-gray-600 font-medium' }}">
                    @if(!Request::is('dashboard/users*'))
                        <div class="absolute left-0 top-1/2 -translate-y-1/2 w-1 h-0 bg-orange-500 rounded-r-full opacity-0 group-hover:h-8 group-hover:opacity-100 transition-all duration-300 ease-out"></div>
                    @else
                        <div class="absolute inset-0 bg-white/20 opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
                    @endif
                    
                    <div class="flex items-center justify-center relative z-10">
                        <i class="bi bi-people-fill text-xl {{ Request::is('dashboard/users*') ? 'text-white drop-shadow-md' : 'text-orange-400 group-hover:text-orange-600 group-hover:rotate-6 group-hover:scale-110' }} transition-all duration-300"></i>
                    </div>
                    <span class="text-sm tracking-wide relative z-10 {{ Request::is('dashboard/users*') ? '' : 'group-hover:translate-x-1 group-hover:text-gray-900' }} transition-transform duration-300">Kelola User</span>
                </a>

                <a href="{{ route('admin.messages.index') }}" 
                   class="group flex items-center gap-4 px-4 py-3.5 rounded-2xl relative overflow-hidden transition-all duration-300 {{ Request::is('dashboard/messages*') ? 'bg-gradient-to-r from-orange-500 via-orange-500 to-orange-400 text-white shadow-[0_8px_20px_-6px_rgba(249,115,22,0.6)] font-bold transform hover:-translate-y-0.5' : 'hover:bg-orange-100/60 text-gray-600 font-medium' }}">
                    @if(!Request::is('dashboard/messages*'))
                        <div class="absolute left-0 top-1/2 -translate-y-1/2 w-1 h-0 bg-orange-500 rounded-r-full opacity-0 group-hover:h-8 group-hover:opacity-100 transition-all duration-300 ease-out"></div>
                    @else
                        <div class="absolute inset-0 bg-white/20 opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
                    @endif
                    
                    <div class="flex items-center justify-center relative z-10">
                        <i class="bi bi-envelope-paper-fill text-xl {{ Request::is('dashboard/messages*') ? 'text-white drop-shadow-md' : 'text-orange-400 group-hover:text-orange-600 group-hover:rotate-6 group-hover:scale-110' }} transition-all duration-300"></i>
                    </div>
                    <span class="text-sm tracking-wide relative z-10 {{ Request::is('dashboard/messages*') ? '' : 'group-hover:translate-x-1 group-hover:text-gray-900' }} transition-transform duration-300">Pesan Masuk</span>
                </a>
            @endif
        </nav>
    </div>

    {{-- Footer/Signout --}}
    <div class="p-5 border-t border-orange-100 mt-auto bg-gradient-to-t from-orange-50/50 to-transparent">
        <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button type="submit" class="flex items-center justify-center gap-3 px-4 py-3.5 w-full bg-red-600 border border-red-500 text-white hover:text-white hover:bg-red-700 hover:shadow-[0_4px_12px_rgba(239,68,68,0.3)] rounded-2xl transition-all duration-300 group">
                <i class="bi bi-power text-xl group-hover:scale-110 group-hover:-rotate-12 transition-transform duration-300"></i> 
                <span class="text-sm font-black tracking-widest uppercase">Sign Out</span>
            </button>
        </form>
    </div>
</aside>

<style>
    /* Menyembunyikan scrollbar untuk sidebar agar lebih rapi */
    .hide-scroll::-webkit-scrollbar {
        display: none;
    }
    .hide-scroll {
        -ms-overflow-style: none;
        scrollbar-width: none;
    }
</style>
