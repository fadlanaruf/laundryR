@extends('layouts.app')

@section('title', 'Masuk - Laundry3RZ')

@section('content')
<link href="https://fonts.googleapis.com/css2?family=Quicksand:wght@600;700;800&display=swap" rel="stylesheet">

<style>
    .font-cartoon { font-family: 'Quicksand', sans-serif; }
    
    .login-card {
        border-bottom-width: 10px;
    }

    .input-cartoon {
        border-width: 3px;
        transition: all 0.2s ease;
    }
    
    .input-cartoon:focus {
        border-color: #10b981;
        box-shadow: 4px 4px 0px #ecfdf5;
        transform: translate(-2px, -2px);
    }

    .btn-login {
        box-shadow: 0 8px 0 #059669;
    }
    
    .btn-login:active {
        transform: translateY(8px);
        box-shadow: none;
    }

    .bubble-bg {
        position: absolute;
        background: rgba(16, 185, 129, 0.05);
        border-radius: 50%;
        z-index: -1;
    }
</style>

<div class="font-cartoon min-h-[70vh] flex items-center justify-center px-4 py-12 relative overflow-hidden">
    <div class="bubble-bg w-64 h-64 -top-20 -left-20"></div>
    <div class="bubble-bg w-40 h-40 bottom-10 right-0"></div>

    <div class="max-w-md w-full">
        <div class="text-center mb-8">
            <div class="inline-block p-4 bg-emerald-100 rounded-[2rem] mb-4 rotate-6 shadow-inner">
                <span class="text-5xl">🔑</span>
            </div>
            <h2 class="text-4xl font-black text-slate-900 tracking-tight">Selamat Datang!</h2>
            <p class="text-slate-500 font-bold mt-2">Masuk dulu buat cek cucianmu ya!</p>
        </div>

        <div class="login-card bg-white p-8 md:p-10 rounded-[3rem] border-4 border-emerald-50 shadow-2xl relative">
            
            @if ($errors->any())
                <div class="bg-red-50 border-4 border-red-100 text-red-600 p-4 rounded-2xl mb-6 text-sm font-bold">
                    @foreach ($errors->all() as $error)
                        <p class="flex items-center gap-2"><span>❌</span> {{ $error }}</p>
                    @endforeach
                </div>
            @endif

            <form method="POST" action="{{ route('login') }}">
                @csrf

                <div class="mb-6">
                    <label for="no_hp" class="block text-slate-700 font-black mb-2 ml-2 flex items-center gap-2">
                        <span>📱</span> Nomor HP
                    </label>
                    <input 
                        type="text" 
                        id="no_hp" 
                        name="no_hp"
                        class="input-cartoon w-full px-6 py-4 border-emerald-50 bg-slate-50 rounded-2xl outline-none font-bold text-slate-700 placeholder:text-slate-300"
                        placeholder="Contoh: 08123456789"
                        value="{{ old('no_hp') }}"
                        required
                    >
                </div>

                <div class="mb-8">
                    <label for="password" class="block text-slate-700 font-black mb-2 ml-2 flex items-center gap-2">
                        <span>🔒</span> Password
                    </label>
                    <input 
                        type="password" 
                        id="password" 
                        name="password"
                        class="input-cartoon w-full px-6 py-4 border-emerald-50 bg-slate-50 rounded-2xl outline-none font-bold text-slate-700"
                        placeholder="••••••••"
                        required
                    >
                </div>

                <button 
                    type="submit" 
                    class="btn-login w-full bg-emerald-500 text-white font-black py-5 rounded-3xl text-xl hover:bg-emerald-400 transition-all flex items-center justify-center gap-3 active:translate-y-1"
                >
                    Masuk Sekarang 🚀
                </button>
            </form>

            <div class="mt-8 pt-6 border-t-4 border-dashed border-slate-50 text-center">
                <p class="text-slate-500 font-bold">
                    Belum punya akun? 
                    <a href="{{ route('register') }}" class="text-emerald-500 hover:underline decoration-wavy decoration-2">Daftar Gratis! ✨</a>
                </p>
            </div>
        </div>
    </div>
</div>
@endsection