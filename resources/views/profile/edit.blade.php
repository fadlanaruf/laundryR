@extends('layouts.app')

@section('title', 'Edit Profil - Laundry3RZ')

@section('content')
<link href="https://fonts.googleapis.com/css2?family=Quicksand:wght@600;700;800&display=swap" rel="stylesheet">

<style>
    .font-cartoon { font-family: 'Quicksand', sans-serif; }
    
    .input-cartoon {
        border-width: 3px;
        transition: all 0.2s ease;
    }
    
    .input-cartoon:focus {
        border-color: #10b981;
        box-shadow: 4px 4px 0px #ecfdf5;
        transform: translate(-2px, -2px);
    }

    .btn-update {
        box-shadow: 0 6px 0 #059669;
    }
    
    .btn-update:active {
        transform: translateY(6px);
        box-shadow: none;
    }
</style>

<div class="max-w-2xl mx-auto px-4 py-8 font-cartoon text-slate-800">
    <div class="mb-10 text-center">
        <div class="inline-block p-4 bg-blue-100 rounded-3xl mb-4 -rotate-3">
            <span class="text-4xl">⚙️</span>
        </div>
        <h1 class="text-4xl font-black text-slate-900 tracking-tight">Edit Profil</h1>
        <p class="text-blue-600 font-bold uppercase tracking-widest text-sm mt-2">Update data dirimu biar tetap update!</p>
    </div>

    @if ($errors->any())
        <div class="bg-red-50 border-4 border-red-200 text-red-700 p-6 rounded-[2.5rem] mb-8 shadow-sm">
            <p class="font-black mb-2 flex items-center gap-2 text-sm">
                <span>⚠️</span> Ups! Coba cek lagi:
            </p>
            <ul class="list-disc list-inside font-bold text-xs opacity-80">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    @if (session('success'))
        <div class="bg-emerald-50 border-4 border-emerald-200 text-emerald-700 p-6 rounded-[2.5rem] mb-8 shadow-sm animate-bounce">
            <p class="font-black flex items-center gap-2">
                <span>🎉</span> Hore! {{ session('success') }}
            </p>
        </div>
    @endif

    <div class="bg-white p-8 md:p-12 rounded-[3.5rem] border-4 border-emerald-50 shadow-2xl">
        <form method="POST" action="{{ route('profile.update') }}">
            @csrf
            @method('PUT')

            <div class="mb-8">
                <label for="name" class="block text-slate-700 font-black mb-3 ml-2 flex items-center gap-2">
                    <span>🏷️</span> Nama Lengkap
                </label>
                <input 
                    type="text" 
                    id="name" 
                    name="name"
                    class="input-cartoon w-full px-6 py-4 border-emerald-50 bg-slate-50 rounded-2xl outline-none font-bold text-slate-700"
                    value="{{ old('name', $user->name) }}"
                    required
                >
            </div>

            <div class="mb-8">
                <label for="no_hp" class="block text-slate-700 font-black mb-3 ml-2 flex items-center gap-2">
                    <span>📱</span> Nomor HP
                </label>
                <input 
                    type="text" 
                    id="no_hp" 
                    name="no_hp"
                    class="input-cartoon w-full px-6 py-4 border-emerald-50 bg-slate-50 rounded-2xl outline-none font-bold text-slate-700 font-mono"
                    value="{{ old('no_hp', $user->no_hp) }}"
                    required
                >
            </div>

            <div class="mb-8">
                <label for="alamat" class="block text-slate-700 font-black mb-3 ml-2 flex items-center gap-2">
                    <span>🏠</span> Alamat Rumah
                </label>
                <textarea 
                    id="alamat" 
                    name="alamat"
                    rows="3"
                    class="input-cartoon w-full px-6 py-4 border-emerald-50 bg-slate-50 rounded-2xl outline-none font-bold text-slate-700 resize-none"
                    required
                >{{ old('alamat', $user->alamat) }}</textarea>
            </div>

            <hr class="border-2 border-dashed border-slate-100 mb-8">

            <div class="mb-8">
                <h3 class="font-black text-slate-400 text-xs uppercase tracking-[0.2em] mb-6 flex items-center gap-2">
                    <span class="w-2 h-2 bg-orange-400 rounded-full"></span> Ganti Password (Opsional)
                </h3>

                <div class="space-y-6">
                    <div>
                        <label for="current_password" class="block text-slate-700 font-black mb-2 ml-2 text-sm">Password Sekarang</label>
                        <input type="password" name="current_password" id="current_password" class="input-cartoon w-full px-6 py-4 border-orange-50 bg-orange-50/20 rounded-2xl outline-none font-bold">
                    </div>

                    <div>
                        <label for="password" class="block text-slate-700 font-black mb-2 ml-2 text-sm">Password Baru</label>
                        <input type="password" name="password" id="password" class="input-cartoon w-full px-6 py-4 border-orange-50 bg-orange-50/20 rounded-2xl outline-none font-bold">
                        <p class="text-[10px] font-bold text-slate-400 mt-2 px-2">Kombinasi huruf, angka & simbol ya biar makin aman!</p>
                    </div>

                    <div>
                        <label for="password_confirmation" class="block text-slate-700 font-black mb-2 ml-2 text-sm">Ulangi Password Baru</label>
                        <input type="password" name="password_confirmation" id="password_confirmation" class="input-cartoon w-full px-6 py-4 border-orange-50 bg-orange-50/20 rounded-2xl outline-none font-bold">
                    </div>
                </div>
            </div>

            <div class="flex flex-col sm:flex-row gap-4 pt-4">
                <button 
                    type="submit" 
                    class="btn-update flex-1 bg-emerald-500 text-white font-black py-5 px-8 rounded-3xl text-xl hover:bg-emerald-400 transition-all flex items-center justify-center gap-2"
                >
                    <span>💾</span> Simpan Perubahan
                </button>
                
                <a href="{{ auth()->user()->isAdmin() ? route('admin.dashboard') : route('dashboard') }}" 
                   class="bg-slate-100 text-slate-500 font-black py-5 px-8 rounded-3xl text-xl hover:bg-slate-200 transition-all text-center">
                    Batal
                </a>
            </div>
        </form>
    </div>
</div>
@endsection