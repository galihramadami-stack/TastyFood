@extends('layouts.admin')

@section('page_title', 'Manajemen Berita')

@section('content')
<div class="max-w-[1400px] mx-auto px-4 py-8 animate-fade-in">
    {{-- Glassmorphic Header --}}
    <div class="relative mb-12 p-8 rounded-[2.5rem] overflow-hidden">
        <div class="absolute inset-0 bg-gradient-to-r from-orange-600/10 to-amber-500/10 backdrop-blur-3xl border border-white/20 shadow-2xl"></div>
        <div class="relative flex flex-col md:flex-row items-center justify-between gap-6">
            <div class="flex items-center gap-6">
                <div class="w-20 h-20 rounded-3xl bg-gradient-to-br from-orange-500 to-amber-400 flex items-center justify-center shadow-2xl shadow-orange-500/30 text-white transform hover:-rotate-6 transition-transform duration-500">
                    <i class="bi bi-newspaper text-4xl"></i>
                </div>
                <div>
                    <h2 class="text-4xl font-black text-gray-900 tracking-tight uppercase leading-none">Pusat <span class="text-transparent bg-clip-text bg-gradient-to-r from-orange-500 to-orange-400">Berita</span></h2>
                    <p class="text-sm text-gray-500 mt-3 flex items-center font-bold uppercase tracking-widest">
                        <i class="bi bi-broadcast mr-2 text-orange-500"></i>
                        Total terdapat <span class="mx-1 text-gray-900">{{ $news->count() }}</span> Artikel dipublikasikan
                    </p>
                </div>
            </div>
            <a href="{{ route('berita.create') }}" class="group relative px-10 py-5 bg-gray-900 text-white text-sm font-black uppercase tracking-[0.2em] rounded-2xl transition-all duration-500 shadow-2xl hover:shadow-orange-500/40 hover:-translate-y-1 active:scale-95 overflow-hidden">
                <span class="relative z-10 flex items-center gap-3">
                    <i class="bi bi-plus-circle-fill text-xl group-hover:rotate-90 transition-transform duration-500"></i>
                    Buat Berita Baru
                </span>
                <div class="absolute inset-0 bg-gradient-to-r from-orange-600 to-orange-400 transform translate-y-full group-hover:translate-y-0 transition-transform duration-500"></div>
            </a>
        </div>
    </div>

    {{-- Alert Success --}}
    @if(session('success'))
        <div class="mb-8 p-5 rounded-3xl bg-white border border-green-100 shadow-[0_15px_40px_-10px_rgba(34,197,94,0.1)] flex items-center gap-4 animate-fade-in">
            <div class="w-10 h-10 rounded-2xl bg-green-500 text-white flex items-center justify-center shadow-lg shadow-green-500/20">
                <i class="bi bi-check-lg text-xl"></i>
            </div>
            <p class="text-sm font-bold text-gray-700 tracking-wide">{{ session('success') }}</p>
        </div>
    @endif

    {{-- Table Section --}}
    <div class="bg-white rounded-[3rem] shadow-[0_30px_80px_-15px_rgba(0,0,0,0.05)] border border-gray-100/50 overflow-hidden relative">
        <div class="absolute top-0 left-0 w-full h-1.5 bg-gradient-to-r from-orange-500 via-amber-500 to-orange-500"></div>
        
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-gray-50/50 border-b border-gray-100">
                        <th class="px-8 py-7 text-[11px] font-black text-gray-400 uppercase tracking-[0.2em] w-24 text-center">No</th>
                        <th class="px-8 py-7 text-[11px] font-black text-gray-400 uppercase tracking-[0.2em] w-48">Cover Visual</th>
                        <th class="px-8 py-7 text-[11px] font-black text-gray-400 uppercase tracking-[0.2em]">Detail Konten & Metadata</th>
                        <th class="px-8 py-7 text-[11px] font-black text-gray-400 uppercase tracking-[0.2em] text-center w-56">Kontrol Panel</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-50">
                    @forelse($news as $index => $item)
                    <tr class="group hover:bg-orange-50/10 transition-all duration-500">
                        <td class="px-8 py-8 text-center">
                            <span class="text-lg font-black text-gray-300 group-hover:text-orange-500 transition-colors duration-500">#{{ str_pad($index + 1, 2, '0', STR_PAD_LEFT) }}</span>
                        </td>
                        <td class="px-8 py-8">
                            <div class="relative w-40 h-28 overflow-hidden rounded-3xl shadow-xl border-4 border-white ring-1 ring-gray-100 group-hover:ring-orange-200 group-hover:shadow-orange-500/20 transition-all duration-700">
                                @if($item->image)
                                    <img src="{{ asset('storage/' . $item->image) }}" class="w-full h-full object-cover transform group-hover:scale-110 transition-transform duration-1000" alt="thumb">
                                @else
                                    <div class="flex h-full w-full items-center justify-center bg-gray-50 text-gray-200">
                                        <i class="bi bi-image text-3xl"></i>
                                    </div>
                                @endif
                                <div class="absolute inset-0 bg-gradient-to-t from-black/20 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-500"></div>
                            </div>
                        </td>
                        <td class="px-8 py-8">
                            <div class="max-w-2xl">
                                <h3 class="text-xl font-black text-gray-900 mb-2 group-hover:text-orange-600 transition-colors duration-500 line-clamp-1 uppercase tracking-tight">{{ $item->title }}</h3>
                                <p class="text-sm text-gray-400 mb-6 line-clamp-2 leading-relaxed italic">
                                    {{ Str::limit(strip_tags($item->content), 120) }}
                                </p>
                                <div class="flex flex-wrap items-center gap-4">
                                    <span class="inline-flex items-center px-4 py-2 rounded-2xl text-[10px] font-black bg-gray-50 text-gray-500 border border-gray-100 uppercase tracking-widest group-hover:bg-white group-hover:shadow-sm transition-all">
                                        <i class="bi bi-calendar3 mr-2 text-orange-500"></i>
                                        {{ $item->created_at->format('d M Y') }}
                                    </span>
                                    <span class="inline-flex items-center px-4 py-2 rounded-2xl text-[10px] font-black bg-orange-50 text-orange-600 border border-orange-100 uppercase tracking-widest group-hover:bg-white group-hover:shadow-sm transition-all">
                                        <i class="bi bi-clock mr-2"></i>
                                        {{ $item->created_at->format('H:i') }} WIB
                                    </span>
                                    <span class="inline-flex items-center px-4 py-2 rounded-2xl text-[10px] font-black bg-blue-50 text-blue-600 border border-blue-100 uppercase tracking-widest group-hover:bg-white group-hover:shadow-sm transition-all">
                                        <i class="bi bi-eye mr-2"></i>
                                        {{ rand(100, 999) }} Views
                                    </span>
                                </div>
                            </div>
                        </td>
                        <td class="px-8 py-8 text-center">
                            <div class="flex items-center justify-center gap-4">
                                <a href="{{ route('berita.show', $item->id) }}" class="w-12 h-12 flex items-center justify-center rounded-2xl bg-blue-50 text-blue-600 hover:bg-blue-600 hover:text-white transition-all duration-500 shadow-sm hover:shadow-blue-500/30" title="Detail Artikel">
                                    <i class="bi bi-journal-text text-xl"></i>
                                </a>
                                <a href="{{ route('berita.edit', $item->id) }}" class="w-12 h-12 flex items-center justify-center rounded-2xl bg-amber-50 text-amber-600 hover:bg-amber-600 hover:text-white transition-all duration-500 shadow-sm hover:shadow-amber-500/30" title="Sunting Konten">
                                    <i class="bi bi-pencil-square text-xl"></i>
                                </a>
                                <form action="{{ route('berita.destroy', $item->id) }}" method="POST" class="inline" onsubmit="return confirm('Yakin ingin menghapus berita ini secara permanen?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="w-12 h-12 flex items-center justify-center rounded-2xl bg-red-50 text-red-500 hover:bg-red-500 hover:text-white transition-all duration-500 shadow-sm hover:shadow-red-500/30" title="Hapus Permanen">
                                        <i class="bi bi-trash3-fill text-xl"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="4" class="px-8 py-32 text-center">
                            <div class="flex flex-col items-center">
                                <div class="w-32 h-32 bg-gray-50 rounded-[2.5rem] flex items-center justify-center mb-8 transform rotate-12">
                                    <i class="bi bi-newspaper text-6xl text-gray-200"></i>
                                </div>
                                <h3 class="text-2xl font-black text-gray-900 uppercase tracking-tighter mb-3">Redaksi Masih Kosong</h3>
                                <p class="text-gray-400 text-sm max-w-sm mx-auto mb-10 font-medium">Mulai buat narasi kuliner terbaik Anda sekarang juga untuk menarik lebih banyak pelanggan.</p>
                                <a href="{{ route('berita.create') }}" class="inline-flex items-center gap-3 px-8 py-4 bg-orange-500 text-white font-black uppercase tracking-widest text-xs rounded-2xl shadow-2xl shadow-orange-500/40 hover:bg-orange-600 transition-all">
                                    Buat Berita Pertama <i class="bi bi-arrow-right"></i>
                                </a>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<style>
    @keyframes fade-in {
        from { opacity: 0; transform: translateY(20px); }
        to { opacity: 1; transform: translateY(0); }
    }
    .animate-fade-in {
        animation: fade-in 0.8s cubic-bezier(0.4, 0, 0.2, 1) forwards;
    }
</style>
@endsection
