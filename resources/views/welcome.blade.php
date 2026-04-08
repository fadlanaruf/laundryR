@extends('layouts.app')

@section('title', 'Laundry3RZ - Cuci Jadi Happy!')

@section('content')
<link href="https://fonts.googleapis.com/css2?family=Quicksand:wght@500;600;700&display=swap" rel="stylesheet">

<style>
    .font-cartoon { font-family: 'Quicksand', sans-serif; }
    
    .bubble {
        position: absolute;
        border-radius: 50%;
        background: rgba(16, 185, 129, 0.1);
        animation: float 4s ease-in-out infinite;
        z-index: 0;
    }

    @keyframes float {
        0%, 100% { transform: translateY(0) scale(1); }
        50% { transform: translateY(-20px) scale(1.05); }
    }

    .btn-cartoon {
        transition: all 0.2s ease;
        box-shadow: 0 8px 0 #059669;
    }

    .btn-cartoon:hover {
        transform: translateY(2px);
        box-shadow: 0 6px 0 #059669;
    }

    .btn-cartoon:active {
        transform: translateY(8px);
        box-shadow: none;
    }

    .card-cartoon {
        border-bottom-width: 8px;
    }
</style>

<div class="font-cartoon text-slate-800 pb-20">
    <section class="relative overflow-hidden bg-white py-16 px-4">
        <div class="bubble w-20 h-20 top-10 left-10" style="animation-delay: 0s;"></div>
        <div class="bubble w-32 h-32 bottom-10 right-20" style="animation-delay: 1s;"></div>
        <div class="bubble w-12 h-12 top-1/2 left-1/4" style="animation-delay: 2s;"></div>

        <div class="mx-auto max-w-7xl relative z-10 text-center">
            <div class="inline-flex items-center gap-2 px-6 py-2 mb-8 bg-emerald-50 border-2 border-emerald-200 rounded-full">
                <span class="text-xl">🫧</span>
                <span class="text-emerald-700 font-bold uppercase tracking-wider text-sm">Laundry Paling Happy di Kota!</span>
            </div>
            
            <h1 class="text-6xl md:text-8xl font-extrabold text-slate-900 mb-6 tracking-tight">
                Laundry<span class="text-emerald-500">3RZ</span>
            </h1>
            
            <p class="mx-auto max-w-2xl text-xl md:text-2xl text-slate-600 mb-12 font-medium">
                Pakaian kotor bikin pusing? Tenang, biarkan kami sulap jadi <span class="text-emerald-500 font-bold underline decoration-wavy">wangi & rapi</span> secepat kilat!
            </p>

            <div class="flex flex-col sm:flex-row items-center justify-center gap-6">
                @auth
                    <a href="{{ route('laundry.index') }}" class="btn-cartoon w-full sm:w-auto bg-emerald-500 text-white px-12 py-5 rounded-[2rem] text-2xl font-black">
                        Cek Cucianku 📱
                    </a>
                @else
                    <a href="{{ route('register') }}" class="btn-cartoon w-full sm:w-auto bg-emerald-500 text-white px-12 py-5 rounded-[2rem] text-2xl font-black">
                        Mulai Cuci! 🚀
                    </a>
                    <a href="#harga" class="text-xl font-bold text-emerald-600 hover:text-emerald-700">
                        Lihat Harga Hemat
                    </a>
                @endauth
            </div>
        </div>
    </section>

    <section class="py-20 bg-emerald-50 rounded-[4rem] mx-4 shadow-inner">
        <div class="mx-auto max-w-7xl px-6">
            <div class="text-center mb-16">
                <h2 class="text-4xl md:text-5xl font-black text-slate-900">Mengapa Laundry3RZ?</h2>
                <p class="mt-4 text-lg text-emerald-700 font-bold uppercase tracking-widest">Kualitas Bintang 5, Harga Kaki 5</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-10">
                <div class="card-cartoon bg-white p-10 rounded-[3rem] border-4 border-emerald-100 shadow-xl text-center group">
                    <div class="text-6xl mb-6 transform group-hover:scale-125 transition-transform duration-300">⚡</div>
                    <h3 class="text-2xl font-black mb-4">Kilat 3RZ</h3>
                    <p class="text-slate-600 font-medium leading-relaxed italic">"Tahu-tahu udah bersih!" Sistem kami super efisien biar kamu nggak nunggu lama.</p>
                </div>

                <div class="card-cartoon bg-white p-10 rounded-[3rem] border-4 border-emerald-100 shadow-xl text-center group">
                    <div class="text-6xl mb-6 transform group-hover:rotate-12 transition-transform duration-300">🧼</div>
                    <h3 class="text-2xl font-black mb-4">Super Higienis</h3>
                    <p class="text-slate-600 font-medium leading-relaxed italic">Satu mesin satu pelanggan. Nggak dicampur, nggak bau apek, pasti aman!</p>
                </div>

                <div class="card-cartoon bg-white p-10 rounded-[3rem] border-4 border-emerald-100 shadow-xl text-center group">
                    <div class="text-6xl mb-6 transform group-hover:-translate-y-4 transition-transform duration-300">📱</div>
                    <h3 class="text-2xl font-black mb-4">Update HP</h3>
                    <p class="text-slate-600 font-medium leading-relaxed italic">Pantau status cucianmu lewat dashboard. Lagi dicuci, dijemur, atau siap ambil?</p>
                </div>
            </div>
        </div>
    </section>

    <section id="harga" class="py-24 px-6">
        <div class="mx-auto max-w-7xl">
            <div class="text-center mb-16">
                <h2 class="text-4xl md:text-6xl font-black text-slate-900 mb-4 italic">Daftar Harga Hemat! 💰</h2>
                <div class="w-32 h-3 bg-emerald-400 mx-auto rounded-full"></div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <div class="bg-white p-8 rounded-[3rem] border-4 border-slate-100 shadow-xl flex flex-col items-center">
                    <div class="w-20 h-20 bg-emerald-100 rounded-full flex items-center justify-center text-4xl mb-6">🧺</div>
                    <h3 class="text-2xl font-black mb-2">Hanya Cuci</h3>
                    <div class="text-5xl font-black text-emerald-600 mb-6">3rb <span class="text-lg text-slate-400">/kg</span></div>
                    <ul class="text-center font-bold text-slate-500 space-y-2 mb-8">
                        <li>✅ Cuci Bersih</li>
                        <li>✅ Parfum Wangi</li>
                        <li>❌ Tanpa Gosok</li>
                    </ul>
                </div>

                <div class="bg-white p-8 rounded-[3rem] border-4 border-slate-100 shadow-xl flex flex-col items-center">
                    <div class="w-20 h-20 bg-emerald-100 rounded-full flex items-center justify-center text-4xl mb-6">💨</div>
                    <h3 class="text-2xl font-black mb-2">Hanya Gosok</h3>
                    <div class="text-5xl font-black text-emerald-600 mb-6">3rb <span class="text-lg text-slate-400">/kg</span></div>
                    <ul class="text-center font-bold text-slate-500 space-y-2 mb-8">
                        <li>✅ Gosok Rapi</li>
                        <li>✅ Pelicin Pakaian</li>
                        <li>❌ Tanpa Cuci</li>
                    </ul>
                </div>

                <div class="bg-emerald-500 p-8 rounded-[3rem] border-4 border-emerald-600 shadow-2xl flex flex-col items-center transform scale-105 relative">
                    <div class="absolute -top-5 bg-yellow-400 text-slate-900 px-6 py-1 rounded-full font-black text-sm uppercase shadow-lg">Paling Laris! ⭐</div>
                    <div class="w-20 h-20 bg-white rounded-full flex items-center justify-center text-4xl mb-6">✨</div>
                    <h3 class="text-2xl font-black text-white mb-2">Cuci & Gosok</h3>
                    <div class="text-6xl font-black text-white mb-6 underline decoration-yellow-400">5rb <span class="text-lg opacity-80">/kg</span></div>
                    <ul class="text-center font-bold text-white space-y-2 mb-8">
                        <li>✅ Paket Terima Beres</li>
                        <li>✅ Cuci Bersih</li>
                        <li>✅ Gosok Rapi</li>
                        <li>✅ Wangi Maksimal</li>
                    </ul>
                </div>
            </div>
        </div>
    </section>

    <section class="mx-auto max-w-5xl px-6">
        <div class="bg-slate-900 rounded-[4rem] p-12 text-center relative overflow-hidden">
            <div class="relative z-10">
                <h2 class="text-4xl md:text-5xl font-black text-white mb-8 italic">Pakaianmu Butuh Liburan ke <span class="text-emerald-400">3RZ</span>!</h2>
                @guest
                    <div class="flex flex-col sm:flex-row gap-4 justify-center">
                        <a href="{{ route('register') }}" class="btn-cartoon bg-white text-emerald-600 px-10 py-4 rounded-3xl font-black text-xl">
                            Daftar Sekarang!
                        </a>
                        <a href="{{ route('login') }}" class="px-10 py-4 rounded-3xl font-black text-xl text-white border-4 border-white/20 hover:bg-white/10 transition-all">
                            Masuk Akun
                        </a>
                    </div>
                @endguest
            </div>
        </div>
    </section>
</div>
@endsection

@section('title', 'Laundry3RZ - Cuci Jadi Happy!')

@section('content')
<link href="https://fonts.googleapis.com/css2?family=Quicksand:wght@500;600;700&display=swap" rel="stylesheet">
<style>
    .font-cartoon { font-family: 'Quicksand', sans-serif; }
    .bubble { position: absolute; border-radius: 50%; background: rgba(16, 185, 129, 0.1); animation: float 4s ease-in-out infinite; z-index: 0; }
    @keyframes float { 0%, 100% { transform: translateY(0) scale(1); } 50% { transform: translateY(-20px) scale(1.05); } }
    .btn-cartoon { transition: all 0.2s ease; box-shadow: 0 8px 0 #059669; }
    .btn-cartoon:hover { transform: translateY(2px); box-shadow: 0 6px 0 #059669; }
    .btn-cartoon:active { transform: translateY(8px); box-shadow: none; }
    
    /* Custom Scrollbar Hide untuk slider */
    .no-scrollbar::-webkit-scrollbar { display: none; }
    .no-scrollbar { -ms-overflow-style: none; scrollbar-width: none; }
</style>

<div class="font-cartoon text-slate-800 pb-20">
    <section class="relative overflow-hidden bg-white py-12 md:py-16 px-4">
        <div class="bubble w-20 h-20 top-10 left-10"></div>
        <div class="mx-auto max-w-7xl relative z-10 text-center">
            <div class="inline-flex items-center gap-2 px-6 py-2 mb-8 bg-emerald-50 border-2 border-emerald-200 rounded-full">
                <span class="text-xl">🫧</span>
                <span class="text-emerald-700 font-bold uppercase tracking-wider text-sm">Laundry Paling Happy!</span>
            </div>
            <h1 class="text-5xl md:text-8xl font-extrabold text-slate-900 mb-6 tracking-tight">
                Laundry<span class="text-emerald-500">3RZ</span>
            </h1>
            <p class="mx-auto max-w-2xl text-lg md:text-2xl text-slate-600 mb-12 font-medium">
                Pakaian kotor bikin pusing? Tenang, biarkan kami sulap jadi <span class="text-emerald-500 font-bold underline decoration-wavy">wangi & rapi</span>!
            </p>
            <div class="flex flex-col sm:flex-row items-center justify-center gap-6">
                @auth
                    <a href="{{ route('laundry.index') }}" class="btn-cartoon w-full sm:w-auto bg-emerald-500 text-white px-12 py-5 rounded-[2rem] text-xl font-black italic">Cek Cucianku 📱</a>
                @else
                    <a href="{{ route('register') }}" class="btn-cartoon w-full sm:w-auto bg-emerald-500 text-white px-12 py-5 rounded-[2rem] text-xl font-black italic">Mulai Cuci! 🚀</a>
                @endauth
            </div>
        </div>
    </section>

    <section class="py-16 bg-emerald-50 rounded-[3rem] md:rounded-[4rem] mx-2 md:mx-4 shadow-inner overflow-hidden">
        <div class="px-6 mb-10 text-center">
            <h2 class="text-3xl md:text-5xl font-black text-slate-900">Kenapa Laundry3RZ?</h2>
            <p class="text-emerald-700 font-bold text-sm md:text-base">GESER UNTUK LIHAT DETAILNYA 👉</p>
        </div>

        <div class="flex overflow-x-auto snap-x snap-mandatory no-scrollbar gap-6 px-6 pb-8">
            <div class="snap-center shrink-0 w-[85%] md:w-1/3 bg-white p-8 rounded-[2.5rem] border-4 border-emerald-100 shadow-xl text-center">
                <div class="text-5xl mb-4">⚡</div>
                <h3 class="text-xl font-black mb-2">Kilat 3RZ</h3>
                <p class="text-slate-600 font-medium italic">Sistem super efisien biar kamu nggak nunggu lama.</p>
            </div>

            <div class="snap-center shrink-0 w-[85%] md:w-1/3 bg-white p-8 rounded-[2.5rem] border-4 border-emerald-100 shadow-xl text-center">
                <div class="text-5xl mb-4">🧼</div>
                <h3 class="text-xl font-black mb-2">Super Higienis</h3>
                <p class="text-slate-600 font-medium italic">Satu mesin satu pelanggan. Nggak bau apek!</p>
            </div>

            <div class="snap-center shrink-0 w-[85%] md:w-1/3 bg-white p-8 rounded-[2.5rem] border-4 border-emerald-100 shadow-xl text-center">
                <div class="text-5xl mb-4">📱</div>
                <h3 class="text-xl font-black mb-2">Update HP</h3>
                <p class="text-slate-600 font-medium italic">Pantau status cucianmu lewat dashboard HP.</p>
            </div>
        </div>
    </section>

    <section id="harga" class="py-20 px-4">
        <div class="text-center mb-12">
            <h2 class="text-4xl font-black text-slate-900 mb-2 italic">Harga Hemat! 💰</h2>
            <div class="w-20 h-2 bg-emerald-400 mx-auto rounded-full"></div>
        </div>

        <div class="flex overflow-x-auto snap-x snap-mandatory no-scrollbar gap-6 px-4 pb-10">
            <div class="snap-center shrink-0 w-[80%] md:w-1/3 bg-white p-8 rounded-[3rem] border-4 border-slate-100 shadow-xl flex flex-col items-center">
                <div class="text-4xl mb-4">🧺</div>
                <h3 class="text-xl font-black mb-1">Hanya Cuci</h3>
                <div class="text-4xl font-black text-emerald-600 mb-4">3rb <span class="text-sm text-slate-400">/kg</span></div>
                <ul class="text-sm font-bold text-slate-500 space-y-1 text-center">
                    <li>✅ Cuci Bersih</li>
                    <li>✅ Parfum</li>
                    <li>❌ Gosok</li>
                </ul>
            </div>

            <div class="snap-center shrink-0 w-[80%] md:w-1/3 bg-white p-8 rounded-[3rem] border-4 border-slate-100 shadow-xl flex flex-col items-center">
                <div class="text-4xl mb-4">💨</div>
                <h3 class="text-xl font-black mb-1">Hanya Gosok</h3>
                <div class="text-4xl font-black text-emerald-600 mb-4">3rb <span class="text-sm text-slate-400">/kg</span></div>
                <ul class="text-sm font-bold text-slate-500 space-y-1 text-center">
                    <li>✅ Gosok Rapi</li>
                    <li>✅ Pelicin</li>
                    <li>❌ Cuci</li>
                </ul>
            </div>

            <div class="snap-center shrink-0 w-[80%] md:w-1/3 bg-emerald-500 p-8 rounded-[3rem] border-4 border-emerald-600 shadow-2xl flex flex-col items-center relative">
                <div class="absolute -top-3 bg-yellow-400 text-[10px] px-4 py-1 rounded-full font-black uppercase text-slate-900">Best! ⭐</div>
                <div class="text-4xl mb-4">✨</div>
                <h3 class="text-xl font-black text-white mb-1">Cuci & Gosok</h3>
                <div class="text-5xl font-black text-white mb-4 italic underline decoration-yellow-400">5rb</div>
                <ul class="text-sm font-bold text-white space-y-1 text-center">
                    <li>✅ Terima Beres</li>
                    <li>✅ Wangi Maksimal</li>
                    <li>✅ Packing Rapi</li>
                </ul>
            </div>
        </div>
    </section>

    <section class="mx-auto max-w-5xl px-4">
        <div class="bg-slate-900 rounded-[3rem] md:rounded-[4rem] p-10 text-center relative overflow-hidden">
            <h2 class="text-3xl md:text-5xl font-black text-white mb-8 italic">Yuk, ke <span class="text-emerald-400">3RZ</span>!</h2>
            @guest
                <div class="flex flex-col gap-4 justify-center items-center">
                    <a href="{{ route('register') }}" class="btn-cartoon bg-white text-emerald-600 px-10 py-4 rounded-3xl font-black text-xl w-full max-w-xs italic">Daftar!</a>
                    <a href="{{ route('login') }}" class="text-white font-bold underline opacity-80">Udah punya akun? Masuk</a>
                </div>
            @endguest
        </div>
    </section>
</div>
@endsection