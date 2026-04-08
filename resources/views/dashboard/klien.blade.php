@extends('layouts.app')

@section('title', 'Dashboard Klien - Laundry3RZ')

@section('content')
<link href="https://fonts.googleapis.com/css2?family=Quicksand:wght@600;700;800&display=swap" rel="stylesheet">

<style>
    .font-cartoon { font-family: 'Quicksand', sans-serif; }
    .stat-card { border-bottom-width: 6px; transition: all 0.2s ease; }
    .stat-card:hover { transform: translateY(-5px); }
</style>

<div class="container mx-auto px-4 py-8 font-cartoon">
    <div class="mb-10 text-center md:text-left flex flex-col md:flex-row items-center gap-4">
        <div class="w-16 h-16 bg-emerald-100 rounded-3xl flex items-center justify-center text-3xl shadow-inner">
            👋
        </div>
        <div>
            <h1 class="text-3xl md:text-4xl font-black text-slate-900 tracking-tight">
                Halo, <span class="text-emerald-500">{{ explode(' ', auth()->user()->name)[0] }}!</span>
            </h1>
            <p class="text-slate-500 font-bold uppercase tracking-widest text-xs mt-1">Siap tampil bersih dan wangi hari ini?</p>
        </div>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6 mb-12">
        <div class="stat-card bg-white p-6 rounded-[2rem] border-4 border-emerald-50 shadow-xl flex items-center gap-5">
            <div class="w-14 h-14 bg-emerald-500 rounded-2xl flex items-center justify-center text-2xl text-white shadow-lg shadow-emerald-200">
                📦
            </div>
            <div>
                <p class="text-slate-400 text-xs font-black uppercase tracking-tighter">Total Order</p>
                <p class="text-3xl font-black text-slate-900">{{ $totalOrders }}</p>
            </div>
        </div>

        <div class="stat-card bg-white p-6 rounded-[2rem] border-4 border-orange-50 shadow-xl flex items-center gap-5">
            <div class="w-14 h-14 bg-orange-400 rounded-2xl flex items-center justify-center text-2xl text-white shadow-lg shadow-orange-100">
                ⏳
            </div>
            <div>
                <p class="text-slate-400 text-xs font-black uppercase tracking-tighter">Order Aktif</p>
                <p class="text-3xl font-black text-slate-900">{{ $ongoingOrders }}</p>
            </div>
        </div>

        <div class="stat-card bg-white p-6 rounded-[2rem] border-4 border-blue-50 shadow-xl flex items-center gap-5 sm:col-span-2 lg:col-span-1">
            <div class="w-14 h-14 bg-blue-500 rounded-2xl flex items-center justify-center text-2xl text-white shadow-lg shadow-blue-100">
                📱
            </div>
            <div>
                <p class="text-slate-400 text-xs font-black uppercase tracking-tighter">Nomor HP</p>
                <p class="text-xl font-black text-slate-900">{{ auth()->user()->no_hp }}</p>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8 items-start">
        
        <div class="lg:col-span-2">
            <h2 class="text-2xl font-black text-slate-900 mb-6 flex items-center gap-2">
                <span>⭐</span> Order Terakhir
            </h2>
            
            @if($recentOrder)
            <div class="bg-white p-8 rounded-[3rem] border-4 border-emerald-50 shadow-2xl relative overflow-hidden group">
                <div class="absolute -right-8 -bottom-8 text-9xl opacity-5 group-hover:rotate-12 transition-transform duration-500">🧺</div>
                
                <div class="flex flex-col md:flex-row justify-between gap-6 relative z-10">
                    <div class="space-y-4">
                        <div class="flex items-center gap-3">
                            @php
                                $statusClasses = [
                                    'menunggu' => 'bg-slate-400 border-slate-500',
                                    'proses' => 'bg-orange-400 border-orange-500',
                                    'selesai' => 'bg-emerald-500 border-emerald-600',
                                    'diambil' => 'bg-blue-500 border-blue-600'
                                ];
                                $currentClass = $statusClasses[$recentOrder->status] ?? 'bg-slate-400';
                            @endphp
                            <span class="px-4 py-1.5 rounded-full text-white font-black text-xs uppercase tracking-widest {{ $currentClass }} border-b-4">
                                {{ $recentOrder->status }}
                            </span>
                            <span class="text-slate-300 font-bold">#{{ $recentOrder->id }}</span>
                        </div>
                        
                        <div class="space-y-1">
                            <h3 class="text-2xl font-black text-slate-900 capitalize">{{ $recentOrder->getJenisLayananLabel() }}</h3>
                            <p class="text-slate-500 font-bold">Dipesan pada {{ $recentOrder->tanggal_order->format('d M Y, H:i') }}</p>
                        </div>

                        <div class="grid grid-cols-2 gap-4 pt-4">
                            <div class="bg-slate-50 p-3 rounded-2xl border-2 border-slate-100">
                                <p class="text-[10px] font-black text-slate-400 uppercase">Berat</p>
                                <p class="text-xl font-black text-emerald-600">{{ $recentOrder->berat }} <span class="text-xs uppercase">Kg</span></p>
                            </div>
                            <div class="bg-slate-50 p-3 rounded-2xl border-2 border-slate-100">
                                <p class="text-[10px] font-black text-slate-400 uppercase">Total Harga</p>
                                <p class="text-xl font-black text-slate-900">Rp {{ number_format($recentOrder->harga ?? 0, 0, ',', '.') }}</p>
                            </div>
                        </div>
                    </div>

                    <div class="flex items-end">
                        <a href="{{ route('laundry.show', $recentOrder->id) }}" 
                           class="w-full md:w-auto bg-slate-900 text-white px-8 py-4 rounded-2xl font-black text-center hover:bg-emerald-600 transition-all shadow-lg">
                            Lihat Detail →
                        </a>
                    </div>
                </div>
            </div>
            @else
            <div class="bg-white p-12 rounded-[3rem] border-4 border-dashed border-emerald-100 text-center">
                <div class="text-6xl mb-4">📭</div>
                <p class="text-slate-400 font-bold text-lg mb-6">Belum ada baju kotor yang masuk nih.</p>
                <a href="{{ route('laundry.index') }}" class="inline-block text-emerald-600 font-black hover:underline underline-decoration-wavy">Mulai Order Sekarang! →</a>
            </div>
            @endif
        </div>

        <div>
            <h2 class="text-2xl font-black text-slate-900 mb-6 flex items-center gap-2">
                <span>🚀</span> Akses Cepat
            </h2>
            <div class="space-y-4">
                <a href="{{ route('laundry.index') }}" 
                   class="group block bg-white p-6 rounded-[2rem] border-4 border-emerald-50 shadow-xl hover:bg-emerald-500 transition-all active:translate-y-1">
                    <div class="flex items-center gap-4">
                        <div class="w-12 h-12 bg-emerald-100 rounded-xl flex items-center justify-center text-2xl group-hover:bg-white transition-colors">
                            📋
                        </div>
                        <div>
                            <h4 class="font-black text-slate-900 group-hover:text-white transition-colors">Riwayat Order</h4>
                            <p class="text-sm font-bold text-slate-400 group-hover:text-emerald-100 transition-colors">Lihat semua cucian</p>
                        </div>
                    </div>
                </a>

                <a href="{{ route('profile.edit') }}" 
                   class="group block bg-white p-6 rounded-[2rem] border-4 border-blue-50 shadow-xl hover:bg-blue-500 transition-all active:translate-y-1">
                    <div class="flex items-center gap-4">
                        <div class="w-12 h-12 bg-blue-100 rounded-xl flex items-center justify-center text-2xl group-hover:bg-white transition-colors">
                            👤
                        </div>
                        <div>
                            <h4 class="font-black text-slate-900 group-hover:text-white transition-colors">Data Profil</h4>
                            <p class="text-sm font-bold text-slate-400 group-hover:text-blue-100 transition-colors">Edit Nama & No HP</p>
                        </div>
                    </div>
                </a>
            </div>
        </div>

    </div>
</div>
@endsection