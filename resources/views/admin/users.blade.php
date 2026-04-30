@extends('layouts.admin')

@section('page_title', 'Manajemen Pengguna')

@section('content')
<div class="max-w-[1400px] mx-auto px-4 py-8 animate-fade-in">
    {{-- Glassmorphic Header --}}
    <div class="relative mb-12 p-8 rounded-[2.5rem] overflow-hidden">
        <div class="absolute inset-0 bg-gradient-to-r from-orange-600/10 to-amber-500/10 backdrop-blur-3xl border border-white/20 shadow-2xl"></div>
        <div class="relative flex flex-col md:flex-row items-center justify-between gap-6">
            <div class="flex items-center gap-6">
                <div class="w-20 h-20 rounded-3xl bg-gradient-to-br from-orange-500 to-amber-400 flex items-center justify-center shadow-2xl shadow-orange-500/30 text-white transform hover:-rotate-6 transition-transform duration-500">
                    <i class="bi bi-people-fill text-4xl"></i>
                </div>
                <div>
                    <h2 class="text-4xl font-black text-gray-900 tracking-tight uppercase leading-none">Database <span class="text-transparent bg-clip-text bg-gradient-to-r from-orange-500 to-orange-400">Pengguna</span></h2>
                    <p class="text-sm text-gray-500 mt-3 flex items-center font-bold uppercase tracking-widest">
                        <i class="bi bi-shield-check mr-2 text-orange-500"></i>
                        Total terdapat <span class="mx-1 text-gray-900">{{ $users->count() }}</span> Akun terdaftar
                    </p>
                </div>
            </div>
            <div class="flex items-center gap-3">
                <div class="px-6 py-3 bg-white/80 backdrop-blur-md rounded-2xl border border-white shadow-sm flex items-center gap-3">
                    <span class="w-2 h-2 rounded-full bg-green-500 animate-pulse"></span>
                    <span class="text-[10px] font-black text-gray-500 uppercase tracking-widest">Sistem Aktif</span>
                </div>
            </div>
        </div>
    </div>

    {{-- Alert Section --}}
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
        <div class="absolute top-0 left-0 w-full h-1 bg-gradient-to-r from-orange-500 via-amber-500 to-orange-500"></div>
        
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-gray-50/50 border-b border-gray-100">
                        <th class="px-8 py-6 text-[11px] font-black text-gray-400 uppercase tracking-widest">Identitas User</th>
                        <th class="px-8 py-6 text-[11px] font-black text-gray-400 uppercase tracking-widest">Kontak Email</th>
                        <th class="px-8 py-6 text-[11px] font-black text-gray-400 uppercase tracking-widest text-center">Tgl Registrasi</th>
                        <th class="px-8 py-6 text-[11px] font-black text-gray-400 uppercase tracking-widest text-center">Status Akun</th>
                        <th class="px-8 py-6 text-[11px] font-black text-gray-400 uppercase tracking-widest text-center">Aksi Manajemen</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-50">
                    @foreach($users as $user)
                    <tr class="group hover:bg-orange-50/20 transition-all duration-500">
                        <td class="px-8 py-6">
                            <div class="flex items-center gap-4">
                                <div class="w-12 h-12 rounded-2xl flex items-center justify-center text-white font-black text-lg shadow-xl group-hover:scale-110 group-hover:rotate-3 transition-all duration-500 overflow-hidden bg-gradient-to-br from-orange-500 to-amber-400">
                                    @if($user->profile_photo)
                                        <img src="{{ asset('storage/' . $user->profile_photo) }}" class="w-full h-full object-cover">
                                    @else
                                        {{ strtoupper(substr($user->name, 0, 1)) }}
                                    @endif
                                </div>
                                <div>
                                    <p class="font-black text-gray-900 group-hover:text-orange-600 transition-colors uppercase tracking-tight">{{ $user->name }}</p>
                                    <p class="text-[10px] text-gray-400 font-bold uppercase tracking-widest mt-1">ID: #{{ str_pad($user->id, 5, '0', STR_PAD_LEFT) }}</p>
                                </div>
                            </div>
                        </td>
                        <td class="px-8 py-6">
                            <div class="flex flex-col gap-1">
                                <span class="text-sm font-bold text-gray-600">{{ $user->email }}</span>
                                <span class="text-[10px] font-black text-orange-500/50 uppercase tracking-widest">Verified Account</span>
                            </div>
                        </td>
                        <td class="px-8 py-6 text-center">
                            <span class="text-sm font-black text-gray-400">{{ $user->created_at->format('d M Y') }}</span>
                        </td>
                        <td class="px-8 py-6 text-center">
                            @if($user->is_blocked)
                                <span class="inline-flex items-center gap-2 px-4 py-1.5 rounded-full bg-red-50 text-red-500 text-[10px] font-black uppercase tracking-widest border border-red-100 animate-pulse">
                                    <span class="w-1.5 h-1.5 rounded-full bg-red-500"></span>
                                    Blocked
                                </span>
                            @else
                                <span class="inline-flex items-center gap-2 px-4 py-1.5 rounded-full bg-green-50 text-green-500 text-[10px] font-black uppercase tracking-widest border border-green-100">
                                    <span class="w-1.5 h-1.5 rounded-full bg-green-500"></span>
                                    Active
                                </span>
                            @endif
                        </td>
                        <td class="px-8 py-6">
                            <div class="flex items-center justify-center gap-3">
                                {{-- Tombol Blokir/Unblock --}}
                                <form action="{{ route('admin.users.block', $user->id) }}" method="POST">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" 
                                            class="w-10 h-10 rounded-xl flex items-center justify-center transition-all duration-300 {{ $user->is_blocked ? 'bg-green-50 text-green-500 hover:bg-green-500 hover:text-white hover:shadow-lg hover:shadow-green-500/20' : 'bg-amber-50 text-amber-500 hover:bg-amber-500 hover:text-white hover:shadow-lg hover:shadow-amber-500/20' }}" 
                                            title="{{ $user->is_blocked ? 'Buka Blokir' : 'Blokir User' }}">
                                        <i class="bi {{ $user->is_blocked ? 'bi-unlock-fill' : 'bi-slash-circle-fill' }} text-lg"></i>
                                    </button>
                                </form>

                                {{-- Tombol Hapus --}}
                                <form action="{{ route('admin.users.destroy', $user->id) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus user ini secara permanen?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" 
                                            class="w-10 h-10 rounded-xl bg-red-50 text-red-500 flex items-center justify-center hover:bg-red-500 hover:text-white transition-all duration-300 hover:shadow-lg hover:shadow-red-500/20" 
                                            title="Hapus User">
                                        <i class="bi bi-trash3-fill text-lg"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @endforeach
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
