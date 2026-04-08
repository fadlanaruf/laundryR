@extends('layouts.app')

@section('title', 'Admin Dashboard - Laundry3RZ')

@section('content')
<link href="https://fonts.googleapis.com/css2?family=Quicksand:wght@600;700;800&display=swap" rel="stylesheet">

<style>
    .font-cartoon { font-family: 'Quicksand', sans-serif; }
    .admin-card { border-bottom-width: 6px; transition: all 0.2s ease; }
    .admin-card:hover { transform: translateY(-5px); }
    .action-card { transition: all 0.3s cubic-bezier(0.175, 0.885, 0.32, 1.275); }
    .action-card:hover { transform: scale(1.02); }
</style>

<div class="container mx-auto px-4 py-8 font-cartoon">
    <div class="mb-10 flex flex-col md:flex-row justify-between items-center gap-4 text-center md:text-left">
        <div>
            <div class="inline-block p-3 bg-emerald-100 rounded-2xl mb-2 rotate-3">
                <span class="text-3xl">👨‍💼</span>
            </div>
            <h1 class="text-4xl font-black text-slate-900 tracking-tight">Dashboard Admin</h1>
            <p class="text-emerald-600 font-bold uppercase tracking-widest text-xs mt-1">Pantau bisnis makin asyik dan simpel!</p>
        </div>
        <div class="text-right hidden md:block">
            <p class="text-slate-400 font-bold uppercase text-[10px] tracking-[0.2em]">Status Server</p>
            <div class="flex items-center gap-2 justify-end">
                <div class="w-3 h-3 bg-emerald-500 rounded-full animate-ping"></div>
                <span class="font-black text-slate-700">Online & Stabil</span>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 mb-12">
        <div class="admin-card bg-white p-6 rounded-[2.5rem] border-4 border-emerald-50 shadow-xl">
            <div class="w-12 h-12 bg-emerald-100 rounded-2xl flex items-center justify-center text-2xl mb-4">💰</div>
            <p class="text-slate-400 text-[10px] font-black uppercase tracking-tighter">Total Pendapatan</p>
            <p class="text-2xl font-black text-emerald-600">Rp {{ number_format($totalRevenue ?? 0, 0, ',', '.') }}</p>
        </div>

        <div class="admin-card bg-white p-6 rounded-[2.5rem] border-4 border-orange-50 shadow-xl">
            <div class="w-12 h-12 bg-orange-100 rounded-2xl flex items-center justify-center text-2xl mb-4">🧺</div>
            <p class="text-slate-400 text-[10px] font-black uppercase tracking-tighter">Order Aktif</p>
            <p class="text-3xl font-black text-orange-500">{{ $activeOrders }}</p>
        </div>

        <div class="admin-card bg-white p-6 rounded-[2.5rem] border-4 border-blue-50 shadow-xl">
            <div class="w-12 h-12 bg-blue-100 rounded-2xl flex items-center justify-center text-2xl mb-4">✅</div>
            <p class="text-slate-400 text-[10px] font-black uppercase tracking-tighter">Selesai Hari Ini</p>
            <p class="text-3xl font-black text-blue-600">{{ $completedToday }}</p>
        </div>

        <div class="admin-card bg-white p-6 rounded-[2.5rem] border-4 border-purple-50 shadow-xl">
            <div class="w-12 h-12 bg-purple-100 rounded-2xl flex items-center justify-center text-2xl mb-4">👥</div>
            <p class="text-slate-400 text-[10px] font-black uppercase tracking-tighter">Total Pelanggan</p>
            <p class="text-3xl font-black text-purple-600">{{ $totalClients }}</p>
        </div>
    </div>

    <h2 class="text-2xl font-black text-slate-900 mb-6 ml-2">Kontrol Cepat 🚀</h2>
    <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
        <a href="{{ route('admin.laundry.create') }}" 
           class="action-card group relative overflow-hidden bg-emerald-500 p-8 rounded-[3rem] shadow-xl shadow-emerald-200">
            <div class="relative z-10 text-white">
                <div class="text-4xl mb-4">➕</div>
                <h3 class="text-2xl font-black mb-2">Order Baru</h3>
                <p class="text-emerald-100 font-medium text-sm">Input pesanan pelanggan yang baru masuk</p>
            </div>
            <div class="absolute -right-4 -bottom-4 text-8xl opacity-20 group-hover:rotate-12 transition-transform">👕</div>
        </a>

        <a href="{{ route('admin.laundry.index') }}" 
           class="action-card group relative overflow-hidden bg-slate-900 p-8 rounded-[3rem] shadow-xl shadow-slate-300">
            <div class="relative z-10 text-white">
                <div class="text-4xl mb-4">📋</div>
                <h3 class="text-2xl font-black mb-2">Kelola Order</h3>
                <p class="text-slate-400 font-medium text-sm">Cek, edit, atau hapus semua transaksi</p>
            </div>
            <div class="absolute -right-4 -bottom-4 text-8xl opacity-20 group-hover:scale-110 transition-transform">🫧</div>
        </a>

        <a href="{{ route('profile.edit') }}" 
           class="action-card group relative overflow-hidden bg-white p-8 rounded-[3rem] border-4 border-emerald-50 shadow-xl">
            <div class="relative z-10">
                <div class="text-4xl mb-4">👤</div>
                <h3 class="text-2xl font-black text-slate-900 mb-2">Profil Admin</h3>
                <p class="text-slate-400 font-medium text-sm">Ganti password atau info pribadimu</p>
            </div>
            <div class="absolute -right-4 -bottom-4 text-8xl opacity-5 group-hover:-rotate-12 transition-transform">⚙️</div>
        </a>
    </div>
</div>
@endsection