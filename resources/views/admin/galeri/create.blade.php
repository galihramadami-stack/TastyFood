@extends('layouts.admin')

@section('page_title', 'Unggah Foto')

@section('content')
<div class="max-w-[1400px] mx-auto px-4 py-8 animate-fade-in">
    {{-- Glassmorphic Header --}}
    <div class="relative mb-12 p-8 rounded-[2.5rem] overflow-hidden">
        <div class="absolute inset-0 bg-gradient-to-r from-orange-600/10 to-amber-500/10 backdrop-blur-3xl border border-white/20 shadow-2xl"></div>
        <div class="relative flex flex-col md:flex-row items-center justify-between gap-6">
            <div class="flex items-center gap-6">
                <div class="w-20 h-20 rounded-3xl bg-gradient-to-br from-orange-500 to-orange-400 flex items-center justify-center shadow-2xl shadow-amber-500/30 text-white transform hover:-rotate-6 transition-transform duration-500">
                    <i class="bi bi-camera-fill text-4xl"></i>
                </div>
                <div>
                    <h2 class="text-4xl font-black text-gray-900 tracking-tight uppercase leading-none">Unggah <span class="text-transparent bg-clip-text bg-gradient-to-r from-orange-500 to-orange-400">Foto Baru</span></h2>
                    <p class="text-sm text-gray-500 mt-3 flex items-center font-bold uppercase tracking-widest">
                        <i class="bi bi-image-fill mr-2 text-orange-500"></i>
                        Tambahkan koleksi visual terbaik ke dalam galeri
                    </p>
                </div>
            </div>
            <a href="{{ route('galeri.index') }}" class="group inline-flex items-center justify-center px-8 py-4 bg-white/80 backdrop-blur-md text-gray-700 text-sm font-black uppercase tracking-widest rounded-2xl transition-all duration-500 shadow-xl border border-white hover:shadow-2xl hover:-translate-y-1 hover:text-orange-600">
                <i class="bi bi-arrow-left-circle-fill mr-3 text-xl transition-transform duration-500 group-hover:-translate-x-2 text-orange-500"></i>
                Kembali ke Galeri
            </a>
        </div>
    </div>

    <form action="{{ route('galeri.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-10">
            {{-- Left Column: Info --}}
            <div class="lg:col-span-8">
                <div class="bg-white rounded-[3rem] shadow-[0_20px_60px_-15px_rgba(0,0,0,0.05)] border border-gray-100/50 overflow-hidden relative">
                    <div class="absolute top-0 left-0 w-full h-2 bg-gradient-to-r from-orange-500 via-amber-500 to-orange-500"></div>
                    
                    <div class="p-10 md:p-14 space-y-10">
                        {{-- Judul --}}
                        <div class="group">
                            <label for="judul" class="inline-block text-xs font-black text-gray-400 mb-4 uppercase tracking-[0.2em] group-focus-within:text-orange-500 transition-colors">Nama / Judul Foto</label>
                            <input type="text" name="judul" id="judul" value="{{ old('judul') }}" 
                                class="w-full px-0 py-4 bg-transparent border-b-2 border-gray-100 focus:border-orange-500 transition-all outline-none placeholder:text-gray-300 font-black text-2xl md:text-3xl text-gray-900 leading-tight"
                                placeholder="Masukkan nama foto...">
                            @error('judul')
                                <p class="text-red-500 text-xs mt-3 flex items-center gap-2 font-bold italic">
                                    <i class="bi bi-exclamation-triangle-fill"></i> {{ $message }}
                                </p>
                            @enderror
                        </div>

                        <div class="p-8 rounded-[2rem] bg-gray-50 border border-dashed border-gray-200">
                            <p class="text-xs text-gray-400 font-bold uppercase tracking-widest leading-loose">
                                <i class="bi bi-info-circle-fill mr-2 text-orange-500"></i>
                                Pastikan gambar yang diunggah memiliki kualitas tinggi (min. 1080p) untuk hasil terbaik pada tampilan website publik.
                            </p>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Right Column: Media --}}
            <div class="lg:col-span-4 space-y-8">
                {{-- Media Card --}}
                <div class="bg-white rounded-[3rem] shadow-[0_20px_60px_-15px_rgba(0,0,0,0.05)] border border-gray-100/50 p-8 space-y-6">
                    <h3 class="text-sm font-black text-gray-900 uppercase tracking-widest border-l-4 border-orange-500 pl-4">Berkas Media</h3>
                    
                    <div class="grid grid-cols-1 gap-6">
                        {{-- Preview Container --}}
                        <div id="preview-container" class="relative group h-64 rounded-[2rem] overflow-hidden border-4 border-white shadow-xl bg-gray-50 flex items-center justify-center transition-all duration-500 hover:shadow-2xl">
                            <img id="image-preview" class="hidden w-full h-full object-cover">
                            <div id="preview-placeholder" class="text-center p-6">
                                <div class="w-16 h-16 rounded-2xl bg-orange-50 text-orange-500 flex items-center justify-center mx-auto mb-4">
                                    <i class="bi bi-cloud-arrow-up-fill text-3xl"></i>
                                </div>
                                <p class="text-[10px] font-black text-gray-400 uppercase tracking-widest">Belum ada foto terpilih</p>
                            </div>
                        </div>

                        {{-- Input --}}
                        <div class="relative group">
                            <input type="file" name="foto" id="foto" accept="image/*"
                                class="absolute inset-0 w-full h-full opacity-0 cursor-pointer z-10"
                                onchange="previewImage(event)">
                            
                            <div class="border-2 border-dashed border-gray-200 group-hover:border-orange-400 rounded-2xl p-6 transition-all duration-500 flex flex-col items-center justify-center bg-gray-50 group-hover:bg-orange-50/50 text-center">
                                <i class="bi bi-plus-circle-fill text-2xl text-gray-300 group-hover:text-orange-500 transition-colors mb-2"></i>
                                <p class="text-xs text-gray-600 font-black uppercase tracking-wider">Pilih Berkas</p>
                                <p class="text-[8px] text-gray-400 font-bold uppercase mt-1 tracking-widest italic">JPG, PNG, JPEG (Maks. 10MB)</p>
                            </div>
                        </div>
                    </div>
                    @error('foto')
                        <p class="text-red-500 text-xs mt-2 flex items-center gap-1 font-black italic">
                            <i class="bi bi-exclamation-octagon-fill"></i> {{ $message }}
                        </p>
                    @enderror
                </div>

                {{-- Action Card --}}
                <div class="bg-gray-900 rounded-[3rem] shadow-[0_20px_60px_-15px_rgba(0,0,0,0.2)] p-10 space-y-6">
                    <button type="submit" class="group relative w-full px-8 py-6 bg-gradient-to-r from-orange-500 to-amber-500 text-white font-black uppercase tracking-widest text-sm rounded-2xl shadow-2xl shadow-orange-500/40 transition-all duration-500 hover:shadow-orange-500/60 hover:-translate-y-2 active:scale-95 overflow-hidden">
                        <span class="relative z-10 flex items-center justify-center gap-3">
                            <i class="bi bi-cloud-check-fill text-xl group-hover:rotate-12 transition-transform"></i>
                            Publikasikan Foto
                        </span>
                        <div class="absolute inset-0 bg-white/20 transform translate-x-full group-hover:translate-x-0 transition-transform duration-500"></div>
                    </button>
                    
                    <p class="text-[10px] text-white/30 font-bold text-center uppercase tracking-widest leading-relaxed">
                        Foto yang diunggah akan langsung muncul di halaman galeri publik.
                    </p>
                </div>
            </div>
        </div>
    </form>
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

<script>
    function previewImage(event) {
        if(event.target.files && event.target.files[0]) {
            const reader = new FileReader();
            reader.onload = function(){
                const output = document.getElementById('image-preview');
                const placeholder = document.getElementById('preview-placeholder');
                output.src = reader.result;
                output.classList.remove('hidden');
                placeholder.classList.add('hidden');
            };
            reader.readAsDataURL(event.target.files[0]);
        }
    }
</script>
@endsection
