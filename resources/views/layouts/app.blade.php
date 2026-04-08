<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Laundry3RZ - Cuci Jadi Happy!')</title>
    
    <link href="https://fonts.googleapis.com/css2?family=Quicksand:wght@500;600;700;800&display=swap" rel="stylesheet">
    
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    
    <style>
        body { 
            font-family: 'Quicksand', sans-serif; 
            background-color: #f8fafc;
        }
        .nav-cartoon {
            box-shadow: 0 4px 0 #ecfdf5;
        }
        .logo-bounce:hover svg {
            animation: bounce 0.5s infinite alternate;
        }
        @keyframes bounce {
            from { transform: translateY(0); }
            to { transform: translateY(-5px); }
        }
        /* Custom Tooltip sederhana */
        .nav-icon-group:hover .tooltip {
            opacity: 1;
            transform: translateY(0);
        }
    </style>
</head>
<body class="text-slate-800 antialiased">

    <nav class="sticky top-0 z-50 bg-white/90 backdrop-blur-md border-b-4 border-emerald-100 nav-cartoon">
        <div class="container mx-auto px-4 md:px-6 py-3 flex justify-between items-center">
            
            <a href="/" class="flex items-center gap-2 group logo-bounce">
                <div class="w-12 h-12 bg-emerald-500 rounded-2xl flex items-center justify-center shadow-[0_5px_0_#059669] group-active:translate-y-1 group-active:shadow-none transition-all">
                    <svg class="w-7 h-7 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z" />
                    </svg>
                </div>
                <div class="flex flex-col leading-none">
                    <span class="text-2xl font-black tracking-tighter text-slate-900">
                        LAUNDRY<span class="text-emerald-500 italic">3RZ</span>
                    </span>
                    <span class="text-[10px] font-bold text-emerald-600 tracking-[0.2em] uppercase">Cuci Jadi Happy</span>
                </div>
            </a>

            <div class="flex items-center gap-3 md:gap-6">
                @auth
                    <div class="flex items-center bg-emerald-50 p-1 rounded-2xl border-2 border-emerald-100">
                        <a href="{{ auth()->user()->isAdmin() ? route('admin.dashboard') : route('dashboard') }}" 
                           class="nav-icon-group relative p-2 text-emerald-600 hover:bg-white rounded-xl transition-all" title="Dashboard">
                            <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z" />
                            </svg>
                        </a>

                        <a href="{{ route('profile.edit') }}" 
                           class="nav-icon-group relative p-2 text-emerald-600 hover:bg-white rounded-xl transition-all" title="Profil">
                            <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                            </svg>
                        </a>

                        <div class="h-8 w-[2px] bg-emerald-200 mx-1"></div>

                        <form method="POST" action="{{ route('logout') }}" class="inline">
                            @csrf
                            <button type="submit" class="p-2 text-red-500 hover:bg-red-50 rounded-xl transition-all" title="Keluar">
                                <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                                </svg>
                            </button>
                        </form>
                    </div>
                @else
                    <a href="{{ route('login') }}" class="p-3 text-slate-600 hover:text-emerald-500 transition-all" title="Masuk">
                        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                        </svg>
                    </a>
                    <a href="{{ route('register') }}" class="bg-emerald-500 text-white p-3 rounded-2xl shadow-[0_4px_0_#059669] hover:translate-y-[2px] hover:shadow-[0_2px_0_#059669] active:translate-y-[4px] active:shadow-none transition-all" title="Daftar">
                        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z" />
                        </svg>
                    </a>
                @endauth
            </div>
        </div>
    </nav>

    <div class="fixed bottom-6 right-6 z-[60] max-w-xs space-y-3">
        @if ($message = Session::get('success'))
            <div class="bg-white border-4 border-emerald-400 p-4 rounded-[2rem] shadow-2xl flex items-center gap-3 animate-bounce">
                <span class="text-3xl">🎉</span>
                <p class="font-bold text-emerald-700 text-sm">{{ $message }}</p>
            </div>
        @endif

        @if ($message = Session::get('error'))
            <div class="bg-white border-4 border-red-400 p-4 rounded-[2rem] shadow-2xl flex items-center gap-3">
                <span class="text-3xl">⚠️</span>
                <p class="font-bold text-red-700 text-sm">{{ $message }}</p>
            </div>
        @endif
    </div>

    <main class="min-h-screen">
        @yield('content')
    </main>

 <footer class="bg-emerald-950 text-white pt-12 pb-6 rounded-t-[2.5rem] md:rounded-t-[4rem] -mt-10 relative overflow-hidden font-cartoon">
    <div class="absolute top-0 left-0 w-32 h-32 bg-emerald-500/10 rounded-full blur-3xl -translate-x-1/2 -translate-y-1/2"></div>
    
    <div class="container mx-auto px-6 text-center relative z-10">
        <div class="mb-6">
            <div class="text-xl md:text-2xl font-black tracking-tighter mb-1">
                LAUNDRY<span class="text-emerald-400 italic">3RZ</span>
            </div>
            <p class="text-[9px] font-bold text-emerald-500/60 uppercase tracking-[0.4em] mb-6">Cuci Jadi Happy</p>
            
            <div class="flex justify-center gap-4">
                <a href="https://instagram.com/username_kamu" target="_blank" 
                   class="w-10 h-10 bg-white/5 border border-white/10 rounded-xl flex items-center justify-center hover:bg-emerald-500 hover:border-emerald-400 hover:scale-110 hover:-rotate-6 transition-all duration-300 group shadow-lg">
                    <svg class="w-5 h-5 text-emerald-400 group-hover:text-white transition-colors" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24">
                        <rect x="2" y="2" width="20" height="20" rx="5" ry="5"></rect>
                        <path d="M16 11.37A4 4 0 1 1 12.63 8 4 4 0 0 1 16 11.37z"></path>
                        <line x1="17.5" y1="6.5" x2="17.51" y2="6.5"></line>
                    </svg>
                </a>

                <a href="https://wa.me/6282283026203" target="_blank" 
                   class="w-10 h-10 bg-white/5 border border-white/10 rounded-xl flex items-center justify-center hover:bg-emerald-500 hover:border-emerald-400 hover:scale-110 hover:rotate-6 transition-all duration-300 group shadow-lg">
                    <svg class="w-5 h-5 text-emerald-400 group-hover:text-white transition-colors" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.67-1.611-.918-2.206-.242-.579-.487-.5-.67-.508-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.414 0 .018 5.394 0 12.03a11.811 11.811 0 001.54 5.85L0 24l6.117-1.605a11.803 11.803 0 005.925 1.586h.005c6.632 0 12.028-5.396 12.033-12.033a11.846 11.846 0 00-3.53-8.513z"/>
                    </svg>
                </a>
            </div>
        </div>

        <div class="border-t border-white/5 pt-6 mt-4">
            <p class="text-[9px] font-bold text-emerald-800 uppercase tracking-widest">
                &copy; 2026 Laundry3RZ — Biar Pakaianmu Ikut Happy! 🫧
            </p>
        </div>
    </div>
</footer>

</body>
</html>