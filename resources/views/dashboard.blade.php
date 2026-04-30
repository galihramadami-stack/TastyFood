@extends('layouts.admin')

@section('page_title', 'Dashboard')

@section('content')
    @if(auth()->user()->role == 'admin')
        <div class="space-y-8">
            {{-- Welcome Banner --}}
            <div class="bg-gradient-to-r from-gray-900 to-black rounded-3xl p-10 shadow-2xl relative overflow-hidden border-4 border-white">
                <div class="absolute -right-20 -top-20 w-64 h-64 bg-[#f97316]/20 rounded-full blur-3xl"></div>
                <div class="absolute -left-20 -bottom-20 w-64 h-64 bg-[#f97316]/20 rounded-full blur-3xl"></div>
                <div class="relative z-10">
                    <h2 class="text-3xl font-black text-white uppercase tracking-tighter mb-2">Dashboard Overview</h2>
                    <p class="text-gray-400 font-medium text-sm">Selamat datang, Admin! Kelola semua konten restoran Anda dari sini.</p>
                </div>
            </div>

            {{-- 1. Barisan Statistik Utama (Paling Atas) --}}
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                {{-- Card Total Berita --}}
                <div class="bg-white p-8 rounded-3xl shadow-xl border border-gray-100 hover:-translate-y-1 transition-transform relative overflow-hidden group">
                    <div class="absolute top-0 right-0 w-32 h-32 bg-gray-50 rounded-bl-full -z-10 group-hover:bg-[#fff7ed] transition-colors"></div>
                    <div class="flex justify-between items-start">
                        <div class="w-14 h-14 bg-gray-900 rounded-2xl flex items-center justify-center shadow-lg group-hover:bg-[#f97316] transition-colors">
                            <i class="bi bi-newspaper text-white text-2xl"></i>
                        </div>
                        <div class="dropdown">
                            <button class="text-gray-300 hover:text-gray-500"><i class="bi bi-three-dots-vertical"></i></button>
                        </div>
                    </div>
                    <p class="text-gray-400 text-xs font-black uppercase tracking-widest mt-6">Total Berita</p>
                    <div class="flex items-baseline gap-2 mt-2">
                        <h3 class="text-4xl font-black text-gray-900 tracking-tighter">{{ $totalBerita }}</h3>
                        <span class="text-green-500 text-xs font-bold flex items-center bg-green-50 px-2 py-1 rounded-md">
                            <i class="bi bi-arrow-up-short"></i> 12.5%
                        </span>
                    </div>
                    <p class="text-[10px] text-gray-400 mt-1">Konten aktif saat ini</p>
                </div>

                {{-- Card Koleksi Galeri --}}
                <div class="bg-white p-8 rounded-3xl shadow-xl border border-gray-100 hover:-translate-y-1 transition-transform relative overflow-hidden group">
                    <div class="absolute top-0 right-0 w-32 h-32 bg-gray-50 rounded-bl-full -z-10 group-hover:bg-[#fff7ed] transition-colors"></div>
                    <div class="flex justify-between items-start">
                        <div class="w-14 h-14 bg-gray-900 rounded-2xl flex items-center justify-center shadow-lg group-hover:bg-[#f97316] transition-colors">
                            <i class="bi bi-images text-white text-2xl"></i>
                        </div>
                    </div>
                    <p class="text-gray-400 text-xs font-black uppercase tracking-widest mt-6">Koleksi Galeri</p>
                    <h3 class="text-4xl font-black text-gray-900 tracking-tighter mt-2">{{ $totalFoto }}</h3>
                    <p class="text-[10px] text-orange-400 font-medium mt-1">Aset Visual HD</p>
                </div>

                {{-- Card Total Users --}}
                <div class="bg-white p-8 rounded-3xl shadow-xl border border-gray-100 hover:-translate-y-1 transition-transform relative overflow-hidden group">
                    <div class="absolute top-0 right-0 w-32 h-32 bg-gray-50 rounded-bl-full -z-10 group-hover:bg-[#fff7ed] transition-colors"></div>
                    <div class="flex justify-between items-start">
                        <div class="w-14 h-14 bg-gray-900 rounded-2xl flex items-center justify-center shadow-lg group-hover:bg-[#f97316] transition-colors">
                            <i class="bi bi-people-fill text-white text-2xl"></i>
                        </div>
                    </div>
                    <p class="text-gray-400 text-xs font-black uppercase tracking-widest mt-6">Total Users</p>
                    <h3 class="text-4xl font-black text-gray-900 tracking-tighter mt-2">{{ $totalUser }}</h3>
                    <p class="text-[10px] text-blue-400 font-medium mt-1">User terdaftar</p>
                </div>
            </div>

            {{-- 2. Tombol Shortcut Action --}}
            <div class="bg-white p-6 rounded-3xl shadow-xl border border-gray-100 flex flex-col sm:flex-row gap-4 items-center justify-between">
                <div>
                    <h4 class="font-black text-gray-900 uppercase tracking-tight">Quick Actions</h4>
                    <p class="text-xs text-gray-400 font-medium">Tambah konten dengan cepat.</p>
                </div>
                <div class="flex flex-col sm:flex-row gap-3 w-full sm:w-auto mt-4 sm:mt-0">
                    <a href="{{ route('berita.create') }}" class="flex items-center justify-center gap-2 px-6 py-3 bg-[#f97316] text-white rounded-xl text-xs font-black uppercase tracking-widest shadow-lg shadow-[#f97316]/30 hover:bg-[#ea580c] hover:-translate-y-0.5 transition-all">
                        <i class="bi bi-plus-lg"></i> Tambah Berita
                    </a>
                    <a href="{{ route('galeri.create') }}" class="flex items-center justify-center gap-2 px-6 py-3 border-2 border-gray-100 text-gray-600 rounded-xl text-xs font-black uppercase tracking-widest hover:bg-gray-50 hover:-translate-y-0.5 transition-all">
                        <i class="bi bi-upload"></i> Upload Galeri
                    </a>
                </div>
            </div>

            {{-- 3. Riwayat Aktivitas (Bawah) --}}
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 pb-10">
                {{-- Recent Stories --}}
                <div class="bg-white p-8 rounded-3xl shadow-xl border border-gray-100">
                    <div class="flex justify-between items-center mb-8">
                        <h5 class="text-base font-black text-gray-900 uppercase tracking-widest">Recent Stories</h5>
                        <a href="{{ route('berita.index') }}" class="text-[#f97316] text-[10px] font-black uppercase tracking-widest bg-[#fff7ed] px-3 py-1 rounded-md hover:bg-[#f97316] hover:text-white transition-colors">View All</a>
                    </div>
                    <div class="space-y-4">
                        @forelse($recentNews as $item)
                            <div class="flex items-center gap-4 p-2 hover:bg-gray-50 rounded-xl transition-all">
                                <img src="{{ asset('storage/' . $item->image) }}" class="w-12 h-12 rounded-lg object-cover shadow-sm">
                                <div class="flex-1">
                                    <h6 class="text-sm font-bold text-gray-700 line-clamp-1 uppercase">{{ $item->title }}</h6>
                                    <p class="text-[10px] text-gray-400 font-medium">
                                        <i class="bi bi-clock"></i> {{ $item->created_at->diffForHumans() }}
                                    </p>
                                </div>
                                <a href="{{ route('berita.edit', $item->id) }}" class="w-8 h-8 flex items-center justify-center text-gray-400 hover:text-[#f97316] bg-white border border-gray-100 rounded-lg transition-all shadow-sm">
                                    <i class="bi bi-pencil-square text-xs"></i>
                                </a>
                            </div>
                        @empty
                            <p class="text-xs text-gray-400 text-center py-4 italic">Belum ada berita terbaru.</p>
                        @endforelse
                    </div>
                </div>

                {{-- Gallery Update --}}
                <div class="bg-white p-8 rounded-3xl shadow-xl border border-gray-100 flex flex-col">
                    <div class="flex justify-between items-center mb-8">
                        <h5 class="text-base font-black text-gray-900 uppercase tracking-widest">Gallery Update</h5>
                        <a href="{{ route('galeri.index') }}" class="text-[#f97316] text-[10px] font-black uppercase tracking-widest bg-[#fff7ed] px-3 py-1 rounded-md hover:bg-[#f97316] hover:text-white transition-colors">Manage</a>
                    </div>
                    <div class="grid grid-cols-2 md:grid-cols-4 gap-3">
                        @forelse($recentGalleries as $galeri)
                            <div class="aspect-square rounded-lg overflow-hidden border border-gray-50 shadow-sm group relative">
                                <img src="{{ asset('storage/galeri/' . $galeri->foto) }}" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500">
                                <div class="absolute inset-0 bg-black/20 opacity-0 group-hover:opacity-100 transition-opacity"></div>
                            </div>
                        @empty
                            <div class="col-span-4 py-10 text-center border-2 border-dashed border-gray-100 rounded-xl">
                                <p class="text-xs text-gray-400 italic">Galeri masih kosong.</p>
                            </div>
                        @endforelse
                    </div>
                    <div class="mt-auto pt-6 border-t border-gray-50 flex justify-between items-center">
                        <span class="text-[10px] text-gray-400 font-bold uppercase tracking-widest">Total Visual Assets</span>
                        <span class="text-sm font-black text-gray-900">{{ $totalFoto }} Files</span>
                    </div>
                </div>
            </div>
        </div>
    @else
        {{-- Member View Tetap Sama --}}
        <div class="bg-white rounded-2xl p-10 border border-gray-100 shadow-sm flex items-center justify-between overflow-hidden">
            <div class="z-10">
                <h2 class="text-4xl font-black text-gray-800 tracking-tighter uppercase">Welcome, <br><span class="text-[#f97316]">{{ Auth::user()->name }}</span></h2>
                <p class="text-gray-500 mt-4 max-w-xs leading-relaxed italic">Senang melihatmu kembali. Jelajahi menu Tasty Food sekarang.</p>
                <div class="mt-8">
                    <a href="{{ url('/') }}" class="bg-[#f97316] text-white px-8 py-3 rounded-lg text-xs font-bold uppercase tracking-widest shadow-lg shadow-[#f97316]/30 hover:bg-[#ea580c] transition-all">Explore Menu</a>
                </div>
            </div>
            <img src="https://demos.themeselection.com/sneat-bootstrap-html-admin-template/assets/img/illustrations/sitting-girl-with-laptop-light.png" class="hidden md:block w-64 opacity-90" alt="Member Illustration">
        </div>
    @endif
@endsection
