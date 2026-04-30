@extends('layouts.admin')

@section('page_title', 'Edit Berita')

@section('content')
<div class="max-w-[1400px] mx-auto px-4 py-8 animate-fade-in">
    {{-- Glassmorphic Header --}}
    <div class="relative mb-12 p-8 rounded-[2.5rem] overflow-hidden">
        <div class="absolute inset-0 bg-gradient-to-r from-orange-600/10 to-amber-500/10 backdrop-blur-3xl border border-white/20 shadow-2xl"></div>
        <div class="relative flex flex-col md:flex-row items-center justify-between gap-6">
            <div class="flex items-center gap-6">
                <div class="w-20 h-20 rounded-3xl bg-gradient-to-br from-amber-500 to-amber-400 flex items-center justify-center shadow-2xl shadow-amber-500/30 text-white transform hover:-rotate-6 transition-transform duration-500">
                    <i class="bi bi-pencil-square text-4xl"></i>
                </div>
                <div>
                    <h2 class="text-4xl font-black text-gray-900 tracking-tight uppercase leading-none">Penyuntingan <span class="text-transparent bg-clip-text bg-gradient-to-r from-orange-500 to-orange-400">Berita</span></h2>
                    <p class="text-sm text-gray-500 mt-3 flex items-center font-bold uppercase tracking-widest">
                        <i class="bi bi-clock-history mr-2 text-orange-500"></i>
                        Terakhir diperbarui: {{ $news->updated_at->diffForHumans() }}
                    </p>
                </div>
            </div>
            <a href="{{ route('berita.index') }}" class="group inline-flex items-center justify-center px-8 py-4 bg-white/80 backdrop-blur-md text-gray-700 text-sm font-black uppercase tracking-widest rounded-2xl transition-all duration-500 shadow-xl border border-white hover:shadow-2xl hover:-translate-y-1 hover:text-orange-600">
                <i class="bi bi-arrow-left-circle-fill mr-3 text-xl transition-transform duration-500 group-hover:-translate-x-2 text-orange-500"></i>
                Batalkan Perubahan
            </a>
        </div>
    </div>

    <form action="{{ route('berita.update', $news->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-10">
            {{-- Left Column: Main Content --}}
            <div class="lg:col-span-8 space-y-8">
                <div class="bg-white rounded-[3rem] shadow-[0_20px_60px_-15px_rgba(0,0,0,0.05)] border border-gray-100/50 overflow-hidden relative">
                    <div class="absolute top-0 left-0 w-full h-2 bg-gradient-to-r from-orange-500 via-amber-500 to-orange-500 bg-[length:200%_auto] animate-gradient-move"></div>
                    
                    <div class="p-10 md:p-14 space-y-10">
                        {{-- Judul --}}
                        <div class="group">
                            <label for="title" class="inline-block text-xs font-black text-gray-400 mb-4 uppercase tracking-[0.2em] group-focus-within:text-orange-500 transition-colors">Judul Artikel</label>
                            <input type="text" name="title" id="title" value="{{ old('title', $news->title) }}" 
                                class="w-full px-0 py-4 bg-transparent border-b-2 border-gray-100 focus:border-orange-500 transition-all outline-none placeholder:text-gray-300 font-black text-2xl md:text-3xl text-gray-900 leading-tight"
                                placeholder="Edit judul berita...">
                            @error('title')
                                <p class="text-red-500 text-xs mt-3 flex items-center gap-2 font-bold italic">
                                    <i class="bi bi-exclamation-triangle-fill"></i> {{ $message }}
                                </p>
                            @enderror
                        </div>

                        {{-- Konten --}}
                        <div class="group">
                            <div class="flex items-center justify-between mb-4">
                                <label for="content" class="text-xs font-black text-gray-400 uppercase tracking-[0.2em] group-focus-within:text-orange-500 transition-colors">Isi Artikel</label>
                                <div class="flex items-center gap-2">
                                    <span class="text-[10px] font-bold text-orange-500 uppercase tracking-widest bg-orange-50 px-3 py-1 rounded-full border border-orange-100">Live Editor</span>
                                </div>
                            </div>
                            <textarea name="content" id="content" rows="15" 
                                class="w-full px-8 py-8 rounded-[2rem] border-2 border-gray-50 bg-gray-50/30 focus:border-orange-500/20 focus:bg-white focus:ring-[15px] focus:ring-orange-500/5 transition-all outline-none placeholder:text-gray-300 font-medium text-gray-700 leading-[1.8] text-lg resize-none shadow-inner"
                                placeholder="Edit isi berita...">{{ old('content', $news->content) }}</textarea>
                            @error('content')
                                <p class="text-red-500 text-xs mt-3 flex items-center gap-2 font-bold italic">
                                    <i class="bi bi-exclamation-triangle-fill"></i> {{ $message }}
                                </p>
                            @enderror
                        </div>
                    </div>
                </div>
            </div>

            {{-- Right Column: Media & Actions --}}
            <div class="lg:col-span-4 space-y-8">
                {{-- Media Card --}}
                <div class="bg-white rounded-[3rem] shadow-[0_20px_60px_-15px_rgba(0,0,0,0.05)] border border-gray-100/50 p-8 space-y-6">
                    <h3 class="text-sm font-black text-gray-900 uppercase tracking-widest border-l-4 border-orange-500 pl-4">Media Utama</h3>
                    
                    <div class="grid grid-cols-1 gap-6">
                        {{-- Current Image --}}
                        <div class="relative group h-48 rounded-[2rem] overflow-hidden border-4 border-white shadow-lg shadow-gray-200">
                            @if($news->image)
                                <img src="{{ asset('storage/' . $news->image) }}" class="w-full h-full object-cover">
                            @else
                                <div class="w-full h-full bg-gray-50 flex items-center justify-center">
                                    <i class="bi bi-image text-4xl text-gray-200"></i>
                                </div>
                            @endif
                            <div class="absolute inset-0 bg-black/40 flex items-center justify-center opacity-0 group-hover:opacity-100 transition-opacity">
                                <span class="text-white text-[10px] font-black uppercase tracking-widest">Gambar Saat Ini</span>
                            </div>
                        </div>

                        {{-- New Preview Container --}}
                        <div id="new-preview-container" class="hidden relative h-48 rounded-[2rem] overflow-hidden border-4 border-orange-400 shadow-2xl animate-fade-in">
                            <img id="image-preview" class="w-full h-full object-cover">
                            <div class="absolute top-3 left-3 bg-orange-500 text-white text-[8px] font-black uppercase tracking-widest px-3 py-1 rounded-full shadow-lg">Pilihan Baru</div>
                        </div>

                        {{-- Input --}}
                        <div class="relative group mt-2">
                            <input type="file" name="image" id="image" accept="image/*"
                                class="absolute inset-0 w-full h-full opacity-0 cursor-pointer z-10"
                                onchange="previewImage(event)">
                            
                            <div class="border-2 border-dashed border-gray-200 group-hover:border-orange-400 rounded-2xl p-6 transition-all duration-500 flex flex-col items-center justify-center bg-gray-50 group-hover:bg-orange-50/50 text-center">
                                <i class="bi bi-cloud-plus-fill text-2xl text-gray-300 group-hover:text-orange-500 transition-colors mb-2"></i>
                                <p class="text-xs text-gray-600 font-black uppercase tracking-wider">Ganti Media</p>
                                <p class="text-[8px] text-gray-400 font-bold uppercase mt-1 tracking-widest leading-relaxed italic">Biarkan kosong jika tidak ingin mengubah</p>
                            </div>
                        </div>
                    </div>
                    @error('image')
                        <p class="text-red-500 text-xs mt-2 flex items-center gap-1 font-black italic">
                            <i class="bi bi-exclamation-octagon-fill"></i> {{ $message }}
                        </p>
                    @enderror
                </div>

                {{-- Action Card --}}
                <div class="bg-gray-900 rounded-[3rem] shadow-[0_20px_60px_-15px_rgba(0,0,0,0.2)] p-10 space-y-8 relative overflow-hidden">
                    <div class="absolute top-0 right-0 w-32 h-32 bg-amber-500/20 rounded-full blur-3xl -mr-16 -mt-16"></div>
                    
                    <h3 class="relative text-sm font-black text-white uppercase tracking-[0.3em] flex items-center gap-3">
                        <span class="w-2 h-2 rounded-full bg-orange-500 animate-pulse"></span>
                        Opsi Publikasi
                    </h3>

                    <div class="space-y-4">
                        <button type="submit" class="group relative w-full px-8 py-6 bg-gradient-to-r from-orange-500 to-amber-500 text-white font-black uppercase tracking-widest text-sm rounded-2xl shadow-2xl shadow-orange-500/40 transition-all duration-500 hover:shadow-orange-500/60 hover:-translate-y-2 active:scale-95 overflow-hidden">
                            <span class="relative z-10 flex items-center justify-center gap-3">
                                <i class="bi bi-check-circle-fill text-xl group-hover:rotate-12 transition-transform"></i>
                                Perbarui Berita
                            </span>
                            <div class="absolute inset-0 bg-white/20 transform translate-x-full group-hover:translate-x-0 transition-transform duration-500"></div>
                        </button>
                        
                        <a href="{{ route('berita.show', $news->id) }}" class="flex items-center justify-center w-full px-8 py-5 bg-white/10 text-white/70 font-black uppercase tracking-widest text-[10px] rounded-2xl border border-white/10 transition-all duration-500 hover:bg-white hover:text-gray-900 hover:border-white shadow-xl">
                            Lihat Preview Saat Ini
                        </a>
                    </div>

                    <div class="pt-6 border-t border-white/10 text-center">
                        <p class="text-[10px] text-white/30 font-bold uppercase tracking-widest">Perubahan akan langsung terlihat pada halaman publikasi pengunjung.</p>
                    </div>
                </div>
            </div>
        </div>
    </form>
</div>

<style>
    @keyframes gradient-move {
        0% { background-position: 0% 50%; }
        50% { background-position: 100% 50%; }
        100% { background-position: 0% 50%; }
    }
    .animate-gradient-move {
        animation: gradient-move 3s ease infinite;
    }
    @keyframes fade-in {
        from { opacity: 0; transform: translateY(20px); }
        to { opacity: 1; transform: translateY(0); }
    }
    .animate-fade-in {
        animation: fade-in 0.8s cubic-bezier(0.4, 0, 0.2, 1) forwards;
    }
    
    /* Custom Scrollbar for Textarea */
    textarea::-webkit-scrollbar {
        width: 10px;
    }
    textarea::-webkit-scrollbar-track {
        background: transparent;
    }
    textarea::-webkit-scrollbar-thumb {
        background: #f3f4f6;
        border-radius: 20px;
        border: 4px solid white;
    }
    textarea::-webkit-scrollbar-thumb:hover {
        background: #e5e7eb;
    }
</style>

{{-- Script Preview Gambar --}}
<script>
    function previewImage(event) {
        if(event.target.files && event.target.files[0]) {
            const reader = new FileReader();
            reader.onload = function(){
                const output = document.getElementById('image-preview');
                const container = document.getElementById('new-preview-container');
                output.src = reader.result;
                container.classList.remove('hidden');
            };
            reader.readAsDataURL(event.target.files[0]);
        }
    }
</script>
@endsection
