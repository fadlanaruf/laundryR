@extends('layouts.app')

@section('title', 'Detail Order #' . $laundry->id . ' - Laundry3RZ')

@section('content')
<link href="https://fonts.googleapis.com/css2?family=Quicksand:wght@600;700;800&display=swap" rel="stylesheet">

<style>
    .font-cartoon { font-family: 'Quicksand', sans-serif; }
    .ticket-card { border-bottom-width: 10px; }
    .status-badge { box-shadow: 0 4px 0 rgba(0,0,0,0.1); }
    .input-cartoon { border-width: 3px; transition: all 0.2s ease; }
    .input-cartoon:focus { border-color: #10b981; }
</style>

<div class="container mx-auto px-4 py-8 font-cartoon text-slate-800">
    <div class="mb-8">
        <a href="@if(auth()->user()->isAdmin()) {{ route('admin.laundry.index') }} @else {{ route('laundry.index') }} @endif" 
           class="inline-flex items-center gap-2 bg-white px-6 py-3 rounded-2xl font-black text-emerald-600 border-4 border-emerald-50 shadow-sm hover:translate-x-[-5px] transition-all">
            <span>⬅️</span> Kembali
        </a>
    </div>

    <div class="ticket-card bg-white p-8 md:p-12 rounded-[3.5rem] border-4 border-emerald-50 shadow-2xl relative overflow-hidden">
        <div class="absolute -top-10 -right-10 w-40 h-40 bg-emerald-50 rounded-full opacity-60"></div>
        
        <div class="relative z-10">
            <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-6 mb-10 pb-8 border-b-4 border-dashed border-emerald-50">
                <div>
                    <h1 class="text-3xl md:text-5xl font-black text-slate-900 tracking-tight mb-2">Order #{{ $laundry->id }}</h1>
                    <p class="text-slate-400 font-bold uppercase tracking-widest text-sm italic">Terima kasih sudah mempercayai kami!</p>
                </div>
                
                @php
                    $statusClasses = [
                        'menunggu' => 'bg-slate-400 border-slate-500',
                        'proses' => 'bg-orange-400 border-orange-500',
                        'selesai' => 'bg-emerald-500 border-emerald-600',
                        'diambil' => 'bg-blue-500 border-blue-600'
                    ];
                    $currentClass = $statusClasses[$laundry->status] ?? 'bg-slate-400';
                @endphp
                <div class="status-badge px-6 py-3 rounded-full text-white font-black text-lg uppercase tracking-widest {{ $currentClass }} border-b-4">
                    {{ $laundry->status }}
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-10 mb-12">
                <div class="space-y-2">
                    <p class="text-emerald-600 text-xs font-black uppercase tracking-[0.2em]">👤 Pelanggan</p>
                    <div class="bg-emerald-50/50 p-6 rounded-[2rem] border-2 border-emerald-100">
                        <p class="text-xl font-black text-slate-900">{{ $laundry->user->name }}</p>
                        <p class="font-bold text-slate-500 mt-1">{{ $laundry->user->no_hp }}</p>
                        <p class="text-sm text-slate-400 mt-3 font-medium leading-relaxed">{{ $laundry->user->alamat }}</p>
                    </div>
                </div>

                <div class="space-y-4">
                    <div>
                        <p class="text-emerald-600 text-xs font-black uppercase tracking-[0.2em] mb-2">✨ Layanan</p>
                        <p class="text-2xl font-black text-slate-800 capitalize">{{ $laundry->getJenisLayananLabel() }}</p>
                    </div>
                    @if($laundry->berat)
                    <div>
                        <p class="text-emerald-600 text-xs font-black uppercase tracking-[0.2em] mb-2">⚖️ Berat</p>
                        <p class="text-2xl font-black text-slate-800">{{ $laundry->berat }} <span class="text-lg">Kg</span></p>
                    </div>
                    @endif
                </div>

                <div class="space-y-4">
                    @if($laundry->harga)
                    <div>
                        <p class="text-emerald-600 text-xs font-black uppercase tracking-[0.2em] mb-2">💰 Total Bayar</p>
                        <p class="text-4xl font-black text-emerald-600">Rp {{ number_format($laundry->harga ?? 0, 0, ',', '.') }}</p>
                    </div>
                    @endif
                    <div>
                        <p class="text-emerald-600 text-xs font-black uppercase tracking-[0.2em] mb-2">📅 Waktu Order</p>
                        <p class="text-lg font-bold text-slate-600 leading-tight">
                            {{ $laundry->tanggal_order->format('d M Y') }}<br>
                            <span class="text-sm opacity-60">{{ $laundry->tanggal_order->format('H:i') }} WIB</span>
                        </p>
                    </div>
                </div>
            </div>

            @if($laundry->metode_pembayaran || $laundry->antar_jemput || $laundry->tanggal_jemput || $laundry->bukti_pembayaran)
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-12">
                @if($laundry->metode_pembayaran)
                <div>
                    <p class="text-emerald-600 text-xs font-black uppercase tracking-[0.2em] mb-3 ml-2">💳 Metode Pembayaran</p>
                    <div class="bg-emerald-50 p-4 rounded-2xl border-2 border-emerald-100">
                        <p class="text-lg font-black text-slate-800">{{ $laundry->getMetodePembayaranLabel() }}</p>
                    </div>
                </div>
                @endif
                @if($laundry->antar_jemput)
                <div>
                    <p class="text-emerald-600 text-xs font-black uppercase tracking-[0.2em] mb-3 ml-2">🚗 Antar/Jemput</p>
                    <div class="bg-emerald-50 p-4 rounded-2xl border-2 border-emerald-100">
                        <p class="text-lg font-black text-slate-800">{{ $laundry->getAntarJemputLabel() }}</p>
                    </div>
                </div>
                @endif
                @if($laundry->tanggal_jemput)
                <div>
                    <p class="text-emerald-600 text-xs font-black uppercase tracking-[0.2em] mb-3 ml-2">📅 Tanggal & Jam Jemput</p>
                    <div class="bg-emerald-50 p-4 rounded-2xl border-2 border-emerald-100">
                        <p class="text-lg font-black text-slate-800">{{ $laundry->tanggal_jemput->format('d M Y') }}</p>
                        @if($laundry->jam_jemput)
                        <p class="text-sm font-bold text-slate-600 mt-1">🕐 {{ $laundry->jam_jemput }}</p>
                        @endif
                    </div>
                </div>
                @endif
                @if($laundry->bukti_pembayaran)
                <div>
                    <p class="text-emerald-600 text-xs font-black uppercase tracking-[0.2em] mb-3 ml-2">📸 Bukti Pembayaran</p>
                    <div class="bg-emerald-50 p-4 rounded-2xl border-2 border-emerald-100">
                        <a href="{{ asset('storage/' . $laundry->bukti_pembayaran) }}" target="_blank" class="inline-flex items-center gap-2 text-emerald-700 hover:text-emerald-900 font-bold">
                            <span>👁️</span> Lihat Bukti
                        </a>
                    </div>
                </div>
                @endif
            </div>
            @endif

            @if($laundry->catatan)
            <div class="mb-12">
                <p class="text-emerald-600 text-xs font-black uppercase tracking-[0.2em] mb-3 ml-2">📌 Catatan Khusus</p>
                <div class="bg-slate-50 p-6 rounded-3xl border-2 border-slate-100 italic font-bold text-slate-600">
                    "{{ $laundry->catatan }}"
                </div>
            </div>
            @endif

            @if(!auth()->user()->isAdmin())
            <div class="pt-10 border-t-4 border-dashed border-emerald-50">
                <h2 class="text-2xl font-black text-slate-900 mb-6 flex items-center gap-2">
                    <span>🆘</span> Ada Kendala?
                </h2>
                <a href="https://wa.me/6282283026203{{ config('app.admin_phone') }}?text=Halo%20Admin!%20Saya%20punya%20pertanyaan%20tentang%20order%20%23{{ $laundry->id }}" 
                   target="_blank"
                   class="inline-flex items-center gap-3 bg-green-500 text-white px-8 py-4 rounded-2xl font-black text-lg shadow-[0_5px_0_#16a34a] hover:bg-green-400 active:translate-y-1 active:shadow-none transition-all">
                    <span>💬</span> Hubungi Admin via WhatsApp
                </a>
            </div>
            @endif

            @if(auth()->user()->isAdmin())
            <div class="pt-10 border-t-4 border-dashed border-emerald-50">
                <h2 class="text-2xl font-black text-slate-900 mb-6 flex items-center gap-2">
                    <span>⚙️</span> Panel Kontrol Admin
                </h2>

                <div class="flex flex-col lg:flex-row gap-6">
                    <form method="POST" action="{{ route('admin.laundry.updateStatus', $laundry->id) }}" 
                          class="flex-1 flex flex-col sm:flex-row gap-3">
                        @csrf
                        @method('PATCH')
                        
                        <select name="status" class="input-cartoon flex-1 bg-emerald-50/50 border-emerald-100 px-6 py-4 rounded-2xl font-black text-slate-700 outline-none appearance-none">
                            <option value="menunggu" {{ $laundry->status == 'menunggu' ? 'selected' : '' }}>🕒 Menunggu</option>
                            <option value="proses" {{ $laundry->status == 'proses' ? 'selected' : '' }}>🔄 Sedang Diproses</option>
                            <option value="selesai" {{ $laundry->status == 'selesai' ? 'selected' : '' }}>✅ Selesai</option>
                            <option value="diambil" {{ $laundry->status == 'diambil' ? 'selected' : '' }}>🧺 Sudah Diambil</option>
                        </select>
                        <button type="submit" class="bg-emerald-500 text-white px-8 py-4 rounded-2xl font-black shadow-[0_5px_0_#059669] hover:bg-emerald-400 active:translate-y-1 active:shadow-none transition-all">
                            Update Status
                        </button>
                    </form>

                    <div class="flex gap-3">
                        <a href="{{ route('admin.laundry.edit', $laundry->id) }}" 
                           class="flex-1 sm:flex-none bg-blue-500 text-white px-8 py-4 rounded-2xl font-black shadow-[0_5px_0_#2563eb] hover:bg-blue-400 active:translate-y-1 active:shadow-none transition-all flex items-center justify-center gap-2">
                            <span>✏️</span> Edit
                        </a>

                        <form method="POST" action="{{ route('admin.laundry.destroy', $laundry->id) }}" class="flex-1 sm:flex-none">
                            @csrf
                            @method('DELETE')
                            <button type="submit" onclick="return confirm('Yakin mau hapus orderan ini?')" 
                                    class="w-full bg-red-50 text-red-500 px-8 py-4 rounded-2xl font-black border-4 border-red-50 hover:bg-red-500 hover:text-white transition-all">
                                Hapus
                            </button>
                        </form>
                    </div>
                </div>
            </div>
            @endif
        </div>
    </div>
</div>
@endsection