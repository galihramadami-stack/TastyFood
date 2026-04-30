@extends('layouts.admin')

@section('page_title', 'Tambah Berita Baru')

@section('content')
<div class="max-w-[1400px] mx-auto px-4 py-8 animate-fade-in">
    {{-- Glassmorphic Header --}}
    <div class="relative mb-12 p-8 rounded-[2.5rem] overflow-hidden">
        <div class="absolute inset-0 bg-gradient-to-r from-orange-600/10 to-amber-500/10 backdrop-blur-3xl border border-white/20 shadow-2xl"></div>
        <div class="relative flex flex-col md:flex-row items-center justify-between gap-6">
            <div class="flex items-center gap-6">
                <div class="w-20 h-20 rounded-3xl bg-gradient-to-br from-orange-500 to-orange-400 flex items-center justify-center shadow-2xl shadow-orange-500/30 text-white transform hover:rotate-6 transition-transform duration-500">
                    <i class="bi bi-pencil-fill text-4xl"></i>
                </div>
                <div>
                    <h2 class="text-4xl font-black text-gray-900 tracking-tight uppercase leading-none">Draft <span class="text-transparent bg-clip-text bg-gradient-to-r from-orange-500 to-orange-400">Berita Baru</span></h2>
                    <p class="text-sm text-gray-500 mt-3 flex items-center font-bold uppercase tracking-widest">
                        <span class="flex h-2 w-2 rounded-full bg-orange-500 mr-3 animate-ping"></span>
                        Editor Mode Aktif
                    </p>
                </div>
            </div>
            <a href="{{ route('berita.index') }}" class="group inline-flex items-center justify-center px-8 py-4 bg-white/80 backdrop-blur-md text-gray-700 text-sm font-black uppercase tracking-widest rounded-2xl transition-all duration-500 shadow-xl border border-white hover:shadow-2xl hover:-translate-y-1 hover:text-orange-600">
                <i class="bi bi-arrow-left-circle-fill mr-3 text-xl transition-transform duration-500 group-hover:-translate-x-2 text-orange-500"></i>
                Kembali
            </a>
        </div>
    </div>

    <form action="{{ route('berita.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-10">
            {{-- Left Column: Main Content --}}
            <div class="lg:col-span-8 space-y-8">
                <div class="bg-white rounded-[3rem] shadow-[0_20px_60px_-15px_rgba(0,0,0,0.05)] border border-gray-100/50 overflow-hidden relative">
                    <div class="absolute top-0 left-0 w-full h-2 bg-gradient-to-r from-orange-500 via-amber-500 to-orange-500 bg-[length:200%_auto] animate-gradient-move"></div>
                    
                    <div class="p-10 md:p-14 space-y-10">
                        {{-- Judul --}}
                        <div class="group">
                            <label for="title" class="inline-block text-xs font-black text-gray-400 mb-4 uppercase tracking-[0.2em] group-focus-within:text-orange-500 transition-colors">Judul Artikel</label>
                            <input type="text" name="title" id="title" value="{{ old('title') }}" 
                                class="w-full px-0 py-4 bg-transparent border-b-2 border-gray-100 focus:border-orange-500 transition-all outline-none placeholder:text-gray-300 font-black text-2xl md:text-3xl text-gray-900 leading-tight"
                                placeholder="Tuliskan judul berita yang memikat di sini...">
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
                                <span class="text-[10px] font-bold text-gray-300 uppercase tracking-widest bg-gray-50 px-3 py-1 rounded-full border border-gray-100">Markdown Supported</span>
                            </div>
                            <textarea name="content" id="content" rows="15" 
                                class="w-full px-8 py-8 rounded-[2rem] border-2 border-gray-50 bg-gray-50/30 focus:border-orange-500/20 focus:bg-white focus:ring-[15px] focus:ring-orange-500/5 transition-all outline-none placeholder:text-gray-300 font-medium text-gray-700 leading-[1.8] text-lg resize-none shadow-inner"
                                placeholder="Ceritakan detail berita selengkap mungkin...">{{ old('content') }}</textarea>
                            @error('content')
                                <p class="text-red-500 text-xs mt-3 flex items-center gap-2 font-bold italic">
                                    <i class="bi bi-exclamation-triangle-fill"></i> {{ $message }}
                                </p>
                            @enderror
                        </div>
                    </div>
                </div>
            </div>

            {{-- Right Column: Media & Publish --}}
            <div class="lg:col-span-4 space-y-8">
                {{-- Media Card --}}
                <div class="bg-white rounded-[3rem] shadow-[0_20px_60px_-15px_rgba(0,0,0,0.05)] border border-gray-100/50 p-8 space-y-6">
                    <h3 class="text-sm font-black text-gray-900 uppercase tracking-widest border-l-4 border-orange-500 pl-4">Media Unggulan</h3>
                    
                    <div class="relative group">
                        <input type="file" name="image" id="image" accept="image/*"
                            class="absolute inset-0 w-full h-full opacity-0 cursor-pointer z-10"
                            onchange="previewImage(event)">
                        
                        <div id="drop-area" class="aspect-[4/3] border-4 border-dashed border-gray-100 group-hover:border-orange-400 group-hover:bg-orange-50/30 rounded-[2.5rem] p-6 transition-all duration-500 flex flex-col items-center justify-center text-center overflow-hidden">
                            {{-- Placeholder --}}
                            <div id="preview-placeholder">
                                <div class="w-24 h-24 bg-gray-50 rounded-[2rem] flex items-center justify-center shadow-inner border border-gray-100 mx-auto mb-6 group-hover:rotate-12 group-hover:scale-110 transition-all duration-500">
                                    <i class="bi bi-images text-4xl text-gray-300 group-hover:text-orange-500 transition-colors"></i>
                                </div>
                                <p class="text-sm text-gray-600 font-black uppercase tracking-wider mb-2">Unggah Gambar</p>
                                <p class="text-[10px] text-gray-400 font-bold uppercase tracking-widest leading-relaxed">Format: PNG, JPG<br>Maks: 10MB</p>
                            </div>
                            
                            {{-- Preview Image --}}
                            <div id="image-preview-container" class="hidden relative w-full h-full">
                                <img id="image-preview" class="w-full h-full object-cover rounded-[2rem] shadow-2xl border-4 border-white transform scale-105">
                                <div class="absolute inset-0 flex items-center justify-center opacity-0 hover:opacity-100 bg-black/60 transition-opacity rounded-[2rem] backdrop-blur-sm">
                                    <span class="text-white text-xs font-black uppercase tracking-widest border-2 border-white px-6 py-3 rounded-2xl shadow-2xl">Ganti Media</span>
                                </div>
                            </div>
                        </div>
                    </div>
                    @error('image')
                        <p class="text-red-500 text-xs mt-2 flex items-center gap-1 font-black italic">
                            <i class="bi bi-exclamation-octagon-fill"></i> {{ $message }}
                        </p>
                    @enderror
                </div>

                {{-- Publish Card --}}
                <div class="bg-gray-900 rounded-[3rem] shadow-[0_20px_60px_-15px_rgba(0,0,0,0.2)] p-10 space-y-8 relative overflow-hidden">
                    <div class="absolute top-0 right-0 w-32 h-32 bg-orange-500/20 rounded-full blur-3xl -mr-16 -mt-16"></div>
                    
                    <h3 class="relative text-sm font-black text-white uppercase tracking-[0.3em] flex items-center gap-3">
                        <span class="w-2 h-2 rounded-full bg-green-500 animate-pulse"></span>
                        Status: Publikasi
                    </h3>

                    <div class="space-y-4">
                        <button type="submit" class="group relative w-full px-8 py-6 bg-gradient-to-r from-orange-500 to-orange-400 text-white font-black uppercase tracking-widest text-sm rounded-2xl shadow-2xl shadow-orange-500/40 transition-all duration-500 hover:shadow-orange-500/60 hover:-translate-y-2 active:scale-95 overflow-hidden">
                            <span class="relative z-10 flex items-center justify-center gap-3">
                                <i class="bi bi-send-check-fill text-xl group-hover:translate-x-2 transition-transform"></i>
                                Terbitkan Sekarang
                            </span>
                            <div class="absolute inset-0 bg-white/20 transform translate-x-full group-hover:translate-x-0 transition-transform duration-500"></div>
                        </button>
                        
                        <a href="{{ route('berita.index') }}" class="flex items-center justify-center w-full px-8 py-5 bg-white/10 text-white/70 font-black uppercase tracking-widest text-[10px] rounded-2xl border border-white/10 transition-all duration-500 hover:bg-white hover:text-gray-900 hover:border-white shadow-xl">
                            Simpan Sebagai Draft
                        </a>
                    </div>

                    <div class="pt-6 border-t border-white/10 text-center">
                        <p class="text-[10px] text-white/30 font-bold uppercase tracking-widest">Aksi ini bersifat permanen dan akan segera dipublikasikan ke halaman utama.</p>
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
        const input = event.target;
        if (input.files && input.files[0]) {
            const reader = new FileReader();
            reader.onload = function(){
                const dataURL = reader.result;
                const output = document.getElementById('image-preview');
                const placeholder = document.getElementById('preview-placeholder');
                const container = document.getElementById('image-preview-container');
                const dropArea = document.getElementById('drop-area');

                output.src = dataURL;
                container.classList.remove('hidden');
                placeholder.classList.add('hidden');
                
                dropArea.classList.remove('border-dashed');
                dropArea.classList.add('border-solid', 'border-white', 'shadow-inner');
            };
            reader.readAsDataURL(input.files[0]);
        }
    }
</script>
@endsection
