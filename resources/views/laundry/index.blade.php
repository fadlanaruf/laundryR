@extends('layouts.app')

@section('title', 'Daftar Order - Laundry3RZ')

@section('content')
<link href="https://fonts.googleapis.com/css2?family=Quicksand:wght@600;700;800&display=swap" rel="stylesheet">

<style>
    .font-cartoon { font-family: 'Quicksand', sans-serif; }
    .btn-action { transition: all 0.2s ease; box-shadow: 0 4px 0 #e2e8f0; }
    .btn-action:active { transform: translateY(4px); box-shadow: none; }
    .status-bubble { box-shadow: 0 4px 0 rgba(0,0,0,0.05); }
</style>

<div class="container mx-auto px-4 py-8 font-cartoon">
    <div class="mb-10 flex flex-col md:flex-row justify-between items-center gap-6 text-center md:text-left">
        <div>
            <div class="inline-block p-3 bg-emerald-100 rounded-2xl mb-2">
                <span class="text-3xl">🧺</span>
            </div>
            <h1 class="text-4xl font-black text-slate-900 tracking-tight">Daftar Orderan</h1>
            <p class="text-emerald-600 font-bold uppercase tracking-widest text-sm">Cek status bajumu di sini!</p>
        </div>
        
        <a href="{{ auth()->user()->isAdmin() ? route('admin.laundry.create') : route('laundry.create') }}" 
           class="bg-emerald-500 text-white px-8 py-4 rounded-[2rem] font-black text-lg shadow-[0_6px_0_#059669] hover:bg-emerald-400 active:translate-y-1 active:shadow-none transition-all flex items-center gap-2">
            <span>➕</span> Buat Order Baru
        </a>
    </div>

    <div class="bg-white rounded-[3rem] border-4 border-emerald-50 shadow-2xl overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left">
                <thead class="bg-emerald-50/50 border-b-4 border-emerald-100">
                    <tr>
                        <th class="px-6 py-5 text-emerald-800 font-black uppercase text-sm">ID</th>
                        <th class="px-6 py-5 text-emerald-800 font-black uppercase text-sm">
                            @if(auth()->user()->isAdmin()) Pelanggan @else Tanggal @endif
                        </th>
                        <th class="px-6 py-5 text-emerald-800 font-black uppercase text-sm text-center">Layanan</th>
                        <th class="px-6 py-5 text-emerald-800 font-black uppercase text-sm text-center">Berat</th>
                        <th class="px-6 py-5 text-emerald-800 font-black uppercase text-sm text-center">Status</th>
                        <th class="px-6 py-5 text-emerald-800 font-black uppercase text-sm text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y-2 divide-emerald-50">
                    @forelse($laundries as $laundry)
                    <tr class="hover:bg-emerald-50/30 transition-colors">
                        <td class="px-6 py-6">
                            <span class="bg-slate-100 px-3 py-1 rounded-full font-black text-slate-600 text-sm">#{{ $laundry->id }}</span>
                        </td>
                        <td class="px-6 py-6">
                            @if(auth()->user()->isAdmin())
                                <div class="font-bold text-slate-900">{{ $laundry->user->name }}</div>
                                <div class="text-xs text-slate-400 font-bold uppercase tracking-tighter">{{ $laundry->user->no_hp }}</div>
                            @else
                                <div class="font-bold text-slate-600">{{ $laundry->tanggal_order->format('d M Y') }}</div>
                                <div class="text-[10px] text-slate-400 font-bold">{{ $laundry->tanggal_order->format('H:i') }} WIB</div>
                            @endif
                        </td>
                        <td class="px-6 py-6 text-center">
                            <span class="font-bold text-slate-700 bg-slate-50 px-4 py-2 rounded-2xl border border-slate-200">
                                {{ $laundry->getJenisLayananLabel() }}
                            </span>
                        </td>
                        <td class="px-6 py-6 text-center">
                            <div class="font-black text-emerald-600 text-lg">{{ $laundry->berat }} <span class="text-xs text-slate-400 uppercase">Kg</span></div>
                        </td>
                        <td class="px-6 py-6 text-center">
                            @php
                                $statusClasses = [
                                    'menunggu' => 'bg-slate-400 border-slate-500',
                                    'proses' => 'bg-orange-400 border-orange-500',
                                    'selesai' => 'bg-emerald-500 border-emerald-600',
                                    'diambil' => 'bg-blue-500 border-blue-600'
                                ];
                                $currentClass = $statusClasses[$laundry->status] ?? 'bg-slate-400';
                            @endphp
                            <span class="status-bubble px-4 py-1.5 rounded-full text-white font-black text-xs uppercase tracking-widest {{ $currentClass }} border-b-4">
                                {{ $laundry->status }}
                            </span>
                        </td>
                        <td class="px-6 py-6 text-center">
                            <div class="flex justify-center gap-2">
                                @if(auth()->user()->isAdmin())
                                    <a href="{{ route('admin.laundry.show', $laundry->id) }}" class="p-2 bg-emerald-50 text-emerald-600 rounded-xl hover:bg-emerald-600 hover:text-white transition-all" title="Detail">
                                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                                    </a>
                                    <a href="{{ route('admin.laundry.edit', $laundry->id) }}" class="p-2 bg-blue-50 text-blue-600 rounded-xl hover:bg-blue-600 hover:text-white transition-all" title="Edit">
                                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                                    </a>
                                    <form method="POST" action="{{ route('admin.laundry.destroy', $laundry->id) }}" class="inline">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="p-2 bg-red-50 text-red-600 rounded-xl hover:bg-red-600 hover:text-white transition-all" onclick="return confirm('Hapus orderan ini?')" title="Hapus">
                                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                        </button>
                                    </form>
                                @else
                                    <a href="{{ route('laundry.show', $laundry->id) }}" class="bg-emerald-100 text-emerald-700 px-4 py-2 rounded-2xl font-black text-sm hover:bg-emerald-200 transition-all">
                                        DETAIL ✨
                                    </a>
                                @endif
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="px-6 py-20 text-center">
                            <div class="text-6xl mb-4 text-slate-200">📭</div>
                            <p class="text-slate-400 font-bold text-xl">Belum ada orderan masuk nih...</p>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-10 flex justify-center">
        <div class="bg-white p-2 rounded-3xl border-4 border-emerald-50 shadow-lg">
            {{ $laundries->links() }}
        </div>
    </div>
</div>
@endsection