@extends('layouts.admin')

@section('page_title', 'Detail Berita')

@section('content')
<div class="max-w-[1200px] mx-auto px-4 py-8 animate-fade-in">
    {{-- Immersive Header / Action Bar --}}
    <div class="sticky top-4 z-50 mb-10">
        <div class="bg-white/70 backdrop-blur-2xl border border-white/40 shadow-[0_10px_40px_-10px_rgba(0,0,0,0.1)] rounded-[2.5rem] p-4 flex items-center justify-between gap-4">
            <a href="{{ route('berita.index') }}" class="group flex items-center gap-3 px-6 py-3 bg-gray-900 text-white text-xs font-black uppercase tracking-[0.2em] rounded-2xl transition-all duration-500 hover:shadow-2xl hover:shadow-gray-900/40 hover:-translate-y-1">
                <i class="bi bi-chevron-left transition-transform duration-500 group-hover:-translate-x-2"></i>
                Daftar
            </a>

            <div class="flex items-center gap-3">
                <a href="{{ route('berita.edit', $news->id) }}" class="flex items-center gap-2 px-6 py-3 bg-amber-500 text-white text-xs font-black uppercase tracking-[0.2em] rounded-2xl shadow-xl shadow-amber-500/20 transition-all duration-500 hover:shadow-amber-500/40 hover:-translate-y-1">
                    <i class="bi bi-pencil-square"></i> Edit
                </a>
                <form action="{{ route('berita.destroy', $news->id) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus berita ini secara permanen?')" class="inline">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="flex items-center gap-2 px-6 py-3 bg-red-500 text-white text-xs font-black uppercase tracking-[0.2em] rounded-2xl shadow-xl shadow-red-500/20 transition-all duration-500 hover:shadow-red-500/40 hover:-translate-y-1">
                        <i class="bi bi-trash3-fill"></i> Hapus
                    </button>
                </form>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 items-start">
        {{-- Main Article Column --}}
        <div class="lg:col-span-8">
            <div class="bg-white rounded-[4rem] shadow-[0_30px_100px_-20px_rgba(0,0,0,0.05)] border border-gray-100 overflow-hidden relative">
                {{-- Hero Section --}}
                <div class="relative w-full aspect-video overflow-hidden">
                    @if($news->image)
                        <img src="{{ asset('storage/' . $news->image) }}" 
                             alt="{{ $news->title }}" 
                             class="w-full h-full object-cover transform transition-transform duration-[2s] hover:scale-110"
                             onerror="this.onerror=null;this.src='https://placehold.co/1200x800?text=Image+Not+Found';">
                    @else
                        <div class="w-full h-full bg-gradient-to-br from-gray-100 to-gray-200 flex items-center justify-center">
                            <i class="bi bi-image text-8xl text-gray-300"></i>
                        </div>
                    @endif
                    <div class="absolute inset-0 bg-gradient-to-t from-white via-transparent to-transparent"></div>
                </div>

                <div class="p-10 md:p-16 -mt-32 relative">
                    {{-- Title Area --}}
                    <div class="bg-white/90 backdrop-blur-xl p-8 md:p-12 rounded-[3rem] shadow-2xl shadow-gray-200/50 mb-12 border border-white">
                        <div class="flex items-center gap-3 mb-6">
                            <span class="w-12 h-1 bg-orange-500 rounded-full"></span>
                            <span class="text-[10px] font-black text-orange-500 uppercase tracking-[0.4em]">Berita Utama</span>
                        </div>
                        <h1 class="text-4xl md:text-6xl font-black text-gray-900 leading-[1.1] tracking-tight mb-8">
                            {{ $news->title }}
                        </h1>
                        <div class="flex flex-wrap items-center gap-6 text-gray-400">
                            <div class="flex items-center gap-2">
                                <i class="bi bi-calendar3 text-orange-500"></i>
                                <span class="text-xs font-bold uppercase tracking-widest">{{ $news->created_at->format('d M Y') }}</span>
                            </div>
                            <div class="flex items-center gap-2">
                                <i class="bi bi-clock text-orange-500"></i>
                                <span class="text-xs font-bold uppercase tracking-widest">{{ $news->created_at->format('H:i') }} WIB</span>
                            </div>
                        </div>
                    </div>

                    {{-- Content Area --}}
                    <div class="prose prose-orange max-w-none">
                        <div class="article-body text-gray-700 leading-[2] text-lg md:text-xl font-medium space-y-8">
                            {!! nl2br(e($news->content)) !!}
                        </div>
                    </div>

                    {{-- Footer Info --}}
                    <div class="mt-16 pt-12 border-t border-gray-100 flex flex-col md:flex-row items-center justify-between gap-6">
                        <div class="flex items-center gap-4">
                            <div class="w-14 h-14 rounded-full bg-gradient-to-br from-orange-500 to-amber-500 flex items-center justify-center text-white shadow-xl shadow-orange-500/20">
                                <i class="bi bi-person-fill text-2xl"></i>
                            </div>
                            <div>
                                <p class="text-[10px] text-gray-400 font-black uppercase tracking-widest mb-1">Diterbitkan Oleh</p>
                                <p class="text-sm font-black text-gray-900 uppercase">Administrator Tasty Food</p>
                            </div>
                        </div>
                        <div class="flex items-center gap-3">
                            <span class="text-[10px] text-gray-400 font-black uppercase tracking-widest">Bagikan:</span>
                            <div class="flex gap-2">
                                <button class="w-10 h-10 rounded-xl bg-gray-50 flex items-center justify-center text-gray-400 hover:bg-orange-500 hover:text-white transition-all duration-500"><i class="bi bi-facebook"></i></button>
                                <button class="w-10 h-10 rounded-xl bg-gray-50 flex items-center justify-center text-gray-400 hover:bg-orange-500 hover:text-white transition-all duration-500"><i class="bi bi-twitter-x"></i></button>
                                <button class="w-10 h-10 rounded-xl bg-gray-50 flex items-center justify-center text-gray-400 hover:bg-orange-500 hover:text-white transition-all duration-500"><i class="bi bi-whatsapp"></i></button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Sidebar Column --}}
        <div class="lg:col-span-4 space-y-8">
            {{-- Quick Stats --}}
            <div class="bg-gray-900 rounded-[3rem] p-10 text-white relative overflow-hidden shadow-2xl shadow-gray-900/20">
                <div class="absolute top-0 right-0 w-40 h-40 bg-orange-500/20 rounded-full blur-3xl -mr-20 -mt-20"></div>
                
                <h3 class="text-xs font-black uppercase tracking-[0.3em] text-orange-500 mb-8 flex items-center gap-3">
                    <span class="w-2 h-2 rounded-full bg-orange-500 animate-ping"></span>
                    Analisis Konten
                </h3>
                
                <div class="space-y-8">
                    <div class="flex items-center justify-between border-b border-white/10 pb-4">
                        <span class="text-xs font-bold text-white/50 uppercase tracking-widest">Karakter</span>
                        <span class="text-xl font-black">{{ strlen($news->content) }}</span>
                    </div>
                    <div class="flex items-center justify-between border-b border-white/10 pb-4">
                        <span class="text-xs font-bold text-white/50 uppercase tracking-widest">Kata</span>
                        <span class="text-xl font-black">{{ str_word_count($news->content) }}</span>
                    </div>
                    <div class="flex items-center justify-between border-b border-white/10 pb-4">
                        <span class="text-xs font-bold text-white/50 uppercase tracking-widest">Estimasi Baca</span>
                        <span class="text-xl font-black text-orange-400">{{ ceil(str_word_count($news->content) / 200) }} Menit</span>
                    </div>
                </div>

                <div class="mt-10 bg-white/5 rounded-2xl p-6 border border-white/10">
                    <p class="text-[10px] font-black text-white/30 uppercase tracking-widest mb-4">Metadata System</p>
                    <div class="space-y-3">
                        <div class="flex items-center gap-3">
                            <i class="bi bi-hash text-orange-500"></i>
                            <span class="text-xs font-mono text-white/60">ID: {{ str_pad($news->id, 6, '0', STR_PAD_LEFT) }}</span>
                        </div>
                        <div class="flex items-center gap-3">
                            <i class="bi bi-hdd-stack text-orange-500"></i>
                            <span class="text-xs font-mono text-white/60">Size: {{ round(strlen($news->content) / 1024, 2) }} KB</span>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Tips Card --}}
            <div class="bg-gradient-to-br from-orange-500 to-amber-500 rounded-[3rem] p-10 text-white shadow-2xl shadow-orange-500/20">
                <div class="w-16 h-16 bg-white/20 backdrop-blur-lg rounded-2xl flex items-center justify-center mb-6">
                    <i class="bi bi-lightbulb-fill text-3xl"></i>
                </div>
                <h4 class="text-xl font-black uppercase tracking-tight leading-tight mb-4 italic">Ingin mengubah tampilan berita ini?</h4>
                <p class="text-sm font-bold text-white/80 leading-relaxed mb-8">Anda dapat memperbarui judul, isi konten, atau mengganti gambar utama dengan menekan tombol edit di atas.</p>
                <a href="{{ route('berita.edit', $news->id) }}" class="inline-flex items-center gap-2 px-8 py-4 bg-white text-orange-600 text-xs font-black uppercase tracking-widest rounded-2xl shadow-2xl transition-all duration-500 hover:scale-105 active:scale-95">
                    Mulai Edit Sekarang
                </a>
            </div>
        </div>
    </div>
</div>

<style>
    @keyframes fade-in {
        from { opacity: 0; transform: translateY(20px); }
        to { opacity: 1; transform: translateY(0); }
    }
    .animate-fade-in {
        animation: fade-in 1s cubic-bezier(0.4, 0, 0.2, 1) forwards;
    }
    
    .article-body p {
        margin-bottom: 2rem;
        text-align: justify;
    }
    
    .prose blockquote {
        border-left: 5px solid #f97316;
        padding-left: 2rem;
        font-style: italic;
        color: #4b5563;
    }
</style>
@endsection
