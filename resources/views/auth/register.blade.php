@extends('layouts.app')

@section('title', 'Daftar Akun - Laundry3RZ')

@section('content')
<link href="https://fonts.googleapis.com/css2?family=Quicksand:wght@600;700;800&display=swap" rel="stylesheet">

<style>
    .font-cartoon { font-family: 'Quicksand', sans-serif; }
    
    .register-card {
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

    .btn-register {
        box-shadow: 0_8px_0_#059669;
    }
    
    .btn-register:active {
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

<div class="font-cartoon min-h-screen flex items-center justify-center px-4 py-16 relative overflow-hidden">
    <div class="bubble-bg w-72 h-72 -top-10 -right-20"></div>
    <div class="bubble-bg w-56 h-56 top-1/2 -left-20"></div>

    <div class="max-w-lg w-full">
        <div class="text-center mb-8">
            <div class="inline-block p-4 bg-emerald-100 rounded-[2rem] mb-4 -rotate-6 shadow-inner">
                <span class="text-5xl">✨</span>
            </div>
            <h2 class="text-4xl font-black text-slate-900 tracking-tight">Gabung Sekarang!</h2>
            <p class="text-slate-500 font-bold mt-2 text-lg">Daftar gratis dan nikmati pakaian wangi setiap hari! 🫧</p>
        </div>

        <div class="register-card bg-white p-8 md:p-12 rounded-[3.5rem] border-4 border-emerald-50 shadow-2xl relative">
            
            @if ($errors->any())
                <div class="bg-red-50 border-4 border-red-100 text-red-600 p-5 rounded-3xl mb-8 text-sm font-bold">
                    <p class="mb-2">⚠️ Ups, tolong cek lagi ya:</p>
                    <ul class="list-disc list-inside opacity-80">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="POST" action="{{ route('register') }}" class="space-y-6">
                @csrf

                <div>
                    <label for="name" class="block text-slate-700 font-black mb-2 ml-2 flex items-center gap-2 text-sm">
                        <span>🏷️</span> Nama Lengkap
                    </label>
                    <input 
                        type="text" id="name" name="name"
                        class="input-cartoon w-full px-6 py-4 border-emerald-50 bg-slate-50 rounded-2xl outline-none font-bold text-slate-700 placeholder:text-slate-300"
                        placeholder="Nama kamu siapa?"
                        value="{{ old('name') }}" required
                    >
                </div>

                <div>
                    <label for="no_hp" class="block text-slate-700 font-black mb-2 ml-2 flex items-center gap-2 text-sm">
                        <span>📱</span> Nomor HP
                    </label>
                    <input 
                        type="text" id="no_hp" name="no_hp"
                        class="input-cartoon w-full px-6 py-4 border-emerald-50 bg-slate-50 rounded-2xl outline-none font-bold text-slate-700 placeholder:text-slate-300"
                        placeholder="Contoh: 08123456789"
                        value="{{ old('no_hp') }}" required
                    >
                </div>

                <div>
                    <label for="alamat" class="block text-slate-700 font-black mb-2 ml-2 flex items-center gap-2 text-sm">
                        <span>🏠</span> Alamat
                    </label>
                    <textarea 
                        id="alamat" name="alamat" rows="2"
                        class="input-cartoon w-full px-6 py-4 border-emerald-50 bg-slate-50 rounded-2xl outline-none font-bold text-slate-700 placeholder:text-slate-300 resize-none"
                        placeholder="Rumah kamu di mana?"
                        required
                    >{{ old('alamat') }}</textarea>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label for="password" class="block text-slate-700 font-black mb-2 ml-2 text-xs">
                            🔒 Password
                        </label>
                        <input 
                            type="password" id="password" name="password"
                            class="input-cartoon w-full px-6 py-4 border-emerald-50 bg-slate-50 rounded-2xl outline-none font-bold text-slate-700"
                            placeholder="••••••••" required
                        >
                    </div>
                    <div>
                        <label for="password_confirmation" class="block text-slate-700 font-black mb-2 ml-2 text-xs">
                            ✅ Konfirmasi
                        </label>
                        <input 
                            type="password" id="password_confirmation" name="password_confirmation"
                            class="input-cartoon w-full px-6 py-4 border-emerald-50 bg-slate-50 rounded-2xl outline-none font-bold text-slate-700"
                            placeholder="••••••••" required
                        >
                    </div>
                </div>
                <p class="text-[10px] font-bold text-slate-400 px-2 italic">Gunakan minimal 8 karakter dengan campuran angka & simbol ya! 🛡️</p>

                <button 
                    type="submit" 
                    class="btn-register w-full bg-emerald-500 text-white font-black py-5 rounded-[2rem] text-xl hover:bg-emerald-400 transition-all flex items-center justify-center gap-3 shadow-[0_8px_0_#059669] active:translate-y-2 active:shadow-none"
                >
                    Daftar Sekarang! 🚀
                </button>
            </form>

            <div class="mt-10 pt-6 border-t-4 border-dashed border-slate-50 text-center">
                <p class="text-slate-500 font-bold">
                    Sudah punya akun? 
                    <a href="{{ route('login') }}" class="text-emerald-500 hover:underline decoration-wavy decoration-2">Masuk di sini</a>
                </p>
            </div>
        </div>
    </div>
</div>
@endsection