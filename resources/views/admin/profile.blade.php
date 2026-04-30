@extends('layouts.admin')

@section('page_title', 'Profil Admin')

@section('content')
<div class="max-w-5xl mx-auto">
    <div class="mb-6">
        <h2 class="text-2xl font-bold text-gray-800">Profil Saya</h2>
        <p class="text-gray-500 text-sm mt-1">Kelola informasi profil dan keamanan akun Anda.</p>
    </div>

    @if(session('success'))
        <div class="mb-6 p-4 bg-green-50 border border-green-200 text-green-700 rounded-xl flex items-center gap-3">
            <i class="bi bi-check-circle-fill text-xl"></i>
            <span class="font-medium">{{ session('success') }}</span>
        </div>
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <!-- Sidebar Profil -->
        <div class="col-span-1">
            <div class="bg-white border border-gray-100 rounded-2xl shadow-sm overflow-hidden p-8 text-center sticky top-8">
                <div class="w-32 h-32 mx-auto mb-6 rounded-full bg-gradient-to-tr from-orange-100 to-orange-50 flex items-center justify-center border-4 border-white shadow-lg relative overflow-hidden">
                    @if(auth()->user()->profile_photo)
                        <img src="{{ asset('storage/' . auth()->user()->profile_photo) }}" alt="Foto Profil" class="w-full h-full object-cover">
                    @else
                        <i class="bi bi-person-circle text-6xl text-orange-400"></i>
                    @endif
                    <div class="absolute bottom-0 right-0 w-8 h-8 bg-green-500 border-4 border-white rounded-full translate-x-1/4 translate-y-1/4"></div>
                </div>
                <h3 class="text-2xl font-bold text-gray-800 mb-1">{{ auth()->user()->name }}</h3>
                <p class="text-sm text-gray-500 font-medium mb-6">{{ auth()->user()->email }}</p>
                <div class="inline-flex items-center gap-2 px-4 py-2 bg-orange-50 text-orange-600 rounded-full text-xs font-bold uppercase tracking-wider">
                    <i class="bi bi-shield-check text-lg"></i> Administrator
                </div>
            </div>
        </div>

        <!-- Form Edit Profil -->
        <div class="col-span-1 lg:col-span-2">
            <div class="bg-white border border-gray-100 rounded-2xl shadow-sm overflow-hidden">
                <div class="p-8 border-b border-gray-50 bg-gray-50/50">
                    <h3 class="text-xl font-bold text-gray-800 flex items-center gap-3">
                        <i class="bi bi-pencil-square text-orange-500"></i> Edit Informasi Profil
                    </h3>
                </div>
                
                <form action="{{ route('admin.profile.update') }}" method="POST" enctype="multipart/form-data" class="p-8">
                    @csrf
                    @method('PUT')
                    
                    <div class="space-y-6">
                        <!-- Nama Lengkap -->
                        <div>
                            <label class="block text-sm font-bold text-gray-700 mb-2">Nama Lengkap</label>
                            <input type="text" name="name" 
                                   class="w-full px-5 py-3 rounded-xl border border-gray-200 focus:ring-4 focus:ring-orange-500/10 focus:border-orange-500 transition-all outline-none bg-gray-50/50 focus:bg-white @error('name') border-red-500 @enderror" 
                                   value="{{ old('name', auth()->user()->name) }}" required>
                            @error('name') <p class="text-red-500 text-xs mt-2 font-medium">{{ $message }}</p> @enderror
                        </div>

                        <!-- Email -->
                        <div>
                            <label class="block text-sm font-bold text-gray-700 mb-2">Alamat Email</label>
                            <input type="email" name="email" 
                                   class="w-full px-5 py-3 rounded-xl border border-gray-200 focus:ring-4 focus:ring-orange-500/10 focus:border-orange-500 transition-all outline-none bg-gray-50/50 focus:bg-white @error('email') border-red-500 @enderror" 
                                   value="{{ old('email', auth()->user()->email) }}" required>
                            @error('email') <p class="text-red-500 text-xs mt-2 font-medium">{{ $message }}</p> @enderror
                        </div>

                        <!-- Foto Profil -->
                        <div>
                            <label class="block text-sm font-bold text-gray-700 mb-2">Unggah Foto Profil (Opsional)</label>
                            <div class="relative group">
                                <input type="file" name="profile_photo" accept="image/*"
                                       class="w-full px-4 py-3 rounded-xl border border-dashed border-gray-300 group-hover:border-orange-500 transition-colors bg-gray-50/50 cursor-pointer file:hidden @error('profile_photo') border-red-500 @enderror">
                                <div class="absolute inset-y-0 right-4 flex items-center pointer-events-none text-gray-400">
                                    <i class="bi bi-cloud-arrow-up text-xl"></i>
                                </div>
                            </div>
                            <p class="text-[11px] text-gray-400 mt-2 uppercase tracking-tighter font-bold">Format: JPG, PNG, JPEG (Maks. 2MB)</p>
                            @error('profile_photo') <p class="text-red-500 text-xs mt-1 font-medium">{{ $message }}</p> @enderror
                        </div>

                        <div class="py-4">
                            <hr class="border-gray-100">
                        </div>

                        <div class="mb-6">
                            <h4 class="text-base font-bold text-gray-800 flex items-center gap-2 mb-1">
                                <i class="bi bi-lock-fill text-gray-400"></i> Ubah Password
                            </h4>
                            <p class="text-sm text-gray-500">Kosongkan kolom ini jika Anda tidak ingin mengubah password saat ini.</p>
                        </div>

                        <!-- Password Baru -->
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <label class="block text-sm font-bold text-gray-700 mb-2">Password Baru</label>
                                <input type="password" name="password" 
                                       class="w-full px-5 py-3 rounded-xl border border-gray-200 focus:ring-4 focus:ring-orange-500/10 focus:border-orange-500 transition-all outline-none bg-gray-50/50 focus:bg-white @error('password') border-red-500 @enderror" 
                                       placeholder="Minimal 8 karakter">
                                @error('password') <p class="text-red-500 text-xs mt-2 font-medium">{{ $message }}</p> @enderror
                            </div>

                            <!-- Konfirmasi Password -->
                            <div>
                                <label class="block text-sm font-bold text-gray-700 mb-2">Konfirmasi Password</label>
                                <input type="password" name="password_confirmation" 
                                       class="w-full px-5 py-3 rounded-xl border border-gray-200 focus:ring-4 focus:ring-orange-500/10 focus:border-orange-500 transition-all outline-none bg-gray-50/50 focus:bg-white" 
                                       placeholder="Ketik ulang password">
                            </div>
                        </div>

                        <div class="pt-8 mt-8 border-t border-gray-50 flex justify-end">
                            <button type="submit" class="w-full md:w-auto px-8 py-3 bg-orange-500 hover:bg-orange-600 text-white font-bold rounded-xl transition-all shadow-lg shadow-orange-200 flex items-center justify-center gap-2">
                                <i class="bi bi-save"></i> Simpan Perubahan Profil
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection