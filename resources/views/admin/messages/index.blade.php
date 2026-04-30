@extends('layouts.admin')

@section('page_title', 'Kotak Masuk')

@section('content')
<div class="max-w-[1400px] mx-auto px-4 py-8 animate-fade-in">
    {{-- Glassmorphic Header --}}
    <div class="relative mb-12 p-8 rounded-[2.5rem] overflow-hidden">
        <div class="absolute inset-0 bg-gradient-to-r from-orange-600/10 to-amber-500/10 backdrop-blur-3xl border border-white/20 shadow-2xl"></div>
        <div class="relative flex flex-col md:flex-row items-center justify-between gap-6">
            <div class="flex items-center gap-6">
                <div class="w-20 h-20 rounded-3xl bg-gradient-to-br from-orange-500 to-amber-400 flex items-center justify-center shadow-2xl shadow-orange-500/30 text-white transform hover:-rotate-6 transition-transform duration-500">
                    <i class="bi bi-chat-dots-fill text-4xl"></i>
                </div>
                <div>
                    <h2 class="text-4xl font-black text-gray-900 tracking-tight uppercase leading-none">Pesan <span class="text-transparent bg-clip-text bg-gradient-to-r from-orange-500 to-orange-400">Masuk</span></h2>
                    <p class="text-sm text-gray-500 mt-3 flex items-center font-bold uppercase tracking-widest">
                        <i class="bi bi-mailbox2 mr-2 text-orange-500"></i>
                        Total terdapat <span class="mx-1 text-gray-900">{{ $messages->count() }}</span> Aspirasi pengunjung
                    </p>
                </div>
            </div>
            <div class="flex items-center gap-3">
                <div class="px-6 py-3 bg-white/80 backdrop-blur-md rounded-2xl border border-white shadow-sm flex items-center gap-3">
                    <span class="w-2 h-2 rounded-full bg-green-500 animate-pulse"></span>
                    <span class="text-[10px] font-black text-gray-500 uppercase tracking-widest">Server Online</span>
                </div>
            </div>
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
                        <th class="px-8 py-7 text-[11px] font-black text-gray-400 uppercase tracking-[0.2em] w-72">Identitas Pengirim</th>
                        <th class="px-8 py-7 text-[11px] font-black text-gray-400 uppercase tracking-[0.2em]">Subjek & Isi Pesan</th>
                        <th class="px-8 py-7 text-[11px] font-black text-gray-400 uppercase tracking-[0.2em] text-center w-32">Kontrol</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-50">
                    @forelse($messages as $index => $message)
                    <tr class="group hover:bg-orange-50/10 transition-all duration-500">
                        <td class="px-8 py-10 text-center">
                            <span class="text-lg font-black text-gray-300 group-hover:text-orange-500 transition-colors duration-500">#{{ str_pad($index + 1, 2, '0', STR_PAD_LEFT) }}</span>
                        </td>
                        <td class="px-8 py-10">
                            <div class="flex items-center gap-4">
                                <div class="w-12 h-12 rounded-2xl bg-gradient-to-br from-gray-100 to-gray-200 flex items-center justify-center text-gray-400 font-black shadow-inner group-hover:from-orange-500 group-hover:to-orange-400 group-hover:text-white transition-all duration-500">
                                    {{ strtoupper(substr($message->name, 0, 1)) }}
                                </div>
                                <div>
                                    <h4 class="font-black text-gray-900 group-hover:text-orange-600 transition-colors duration-500 uppercase tracking-tight leading-none mb-1">{{ $message->name }}</h4>
                                    <p class="text-[11px] font-bold text-gray-400 tracking-wide">{{ $message->email }}</p>
                                    <div class="mt-3 inline-flex items-center gap-2 text-[9px] font-black text-gray-300 uppercase tracking-widest">
                                        <i class="bi bi-clock-history"></i>
                                        {{ $message->created_at->diffForHumans() }}
                                    </div>
                                </div>
                            </div>
                        </td>
                        <td class="px-8 py-10">
                            <div class="space-y-4">
                                <div class="inline-flex items-center px-4 py-1.5 rounded-full bg-gray-50 text-gray-600 text-[10px] font-black uppercase tracking-widest border border-gray-100">
                                    {{ $message->subject }}
                                </div>
                                <div class="p-6 rounded-[2rem] bg-gray-50/50 border border-gray-100 text-sm text-gray-600 leading-relaxed font-medium italic group-hover:bg-white group-hover:shadow-xl group-hover:shadow-gray-200/50 transition-all duration-500 whitespace-pre-line">
                                    "{{ $message->message }}"
                                </div>
                            </div>
                        </td>
                        <td class="px-8 py-10 text-center">
                            <div class="flex items-center justify-center">
                                <form action="{{ route('admin.messages.destroy', $message->id) }}" method="POST" class="inline" onsubmit="return confirm('Apakah Anda yakin ingin menghapus pesan ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="w-12 h-12 flex items-center justify-center rounded-2xl bg-red-50 text-red-500 hover:bg-red-500 hover:text-white transition-all duration-500 shadow-sm hover:shadow-red-500/30" title="Hapus Pesan">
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
                                <div class="w-32 h-32 bg-gray-50 rounded-[2.5rem] flex items-center justify-center mb-8 transform -rotate-12">
                                    <i class="bi bi-mailbox2 text-6xl text-gray-200"></i>
                                </div>
                                <h3 class="text-2xl font-black text-gray-900 uppercase tracking-tighter mb-3">Kotak Masuk Kosong</h3>
                                <p class="text-gray-400 text-sm max-w-sm mx-auto font-medium">Belum ada aspirasi atau pertanyaan dari pelanggan untuk saat ini.</p>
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
