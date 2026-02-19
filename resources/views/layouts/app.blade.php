<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'VMS PTBA') }} | Dashboard Staff</title>

    <link rel="icon" type="image/png" href="{{ asset('images/logoptba.png') }}">

    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    <script src="https://cdn.tailwindcss.com"></script>
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        body { 
            font-family: 'Plus Jakarta Sans', sans-serif; 
            background-color: #f8fafc; /* Slate 50 */
        }

        .sidebar-link-active {
            background: linear-gradient(to right, rgba(243, 112, 33, 0.1), transparent);
            border-left: 4px solid #f37021;
            color: #003366 !important;
        }

        .glass-header {
            background: rgba(255, 255, 255, 0.8);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            border-bottom: 1px solid rgba(226, 232, 240, 0.8);
        }

        .custom-scrollbar::-webkit-scrollbar { width: 4px; }
        .custom-scrollbar::-webkit-scrollbar-track { background: transparent; }
        .custom-scrollbar::-webkit-scrollbar-thumb { background: #e2e8f0; border-radius: 10px; }
    </style>
</head>
<body class="antialiased overflow-hidden">

    <div class="flex h-screen overflow-hidden">
        
        <aside class="hidden lg:flex flex-col w-72 bg-white border-r border-slate-200 z-30">
            <div class="p-8 flex items-center gap-3">
                <img src="{{ asset('images/logoptba.png') }}" class="h-10 w-auto" alt="Logo PTBA">
                <div class="h-6 w-[1px] bg-slate-200 mx-2"></div>
                <span class="text-xs font-black text-[#003366] tracking-[0.2em] uppercase">VMS<br>Digital</span>
            </div>

            <nav class="flex-1 px-4 space-y-2 overflow-y-auto custom-scrollbar mt-4">
                <p class="px-4 text-[10px] font-black text-slate-400 uppercase tracking-[0.3em] mb-4">Main Menu</p>
                
                <a href="{{ route('dashboard') }}" class="flex items-center gap-3 px-4 py-3.5 text-sm font-bold text-slate-500 hover:text-[#003366] transition-all rounded-xl hover:bg-slate-50 group sidebar-link-active">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path></svg>
                    Dashboard Kontrol
                </a>

                <a href="#" class="flex items-center gap-3 px-4 py-3.5 text-sm font-bold text-slate-500 hover:text-[#003366] transition-all rounded-xl hover:bg-slate-50 group">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                    Daftar Pengunjung
                </a>

                <a href="#" class="flex items-center gap-3 px-4 py-3.5 text-sm font-bold text-slate-500 hover:text-[#003366] transition-all rounded-xl hover:bg-slate-50 group">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"></path></svg>
                    Log Kehadiran
                </a>

                <p class="px-4 text-[10px] font-black text-slate-400 uppercase tracking-[0.3em] mb-4 mt-8">Laporan & Audit</p>
                
                <a href="#" class="flex items-center gap-3 px-4 py-3.5 text-sm font-bold text-slate-500 hover:text-[#003366] transition-all rounded-xl hover:bg-slate-50 group">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-2m3 2v-4m3 2v-6m-12 9h18"></path></svg>
                    Statistik Operasional
                </a>
            </nav>

            <div class="p-6 border-t border-slate-100">
                <div class="bg-slate-50 rounded-2xl p-4 flex items-center gap-3 border border-slate-100">
                    <div class="w-10 h-10 rounded-full bg-[#003366] flex items-center justify-center text-white font-bold text-xs uppercase shadow-lg shadow-blue-900/20">
                        {{ substr(Auth::user()->name, 0, 2) }}
                    </div>
                    <div class="flex-1 min-w-0">
                        <p class="text-xs font-black text-[#003366] truncate uppercase tracking-tight">{{ Auth::user()->name }}</p>
                        <p class="text-[10px] font-medium text-slate-400 truncate tracking-wide">Staff Internal</p>
                    </div>
                </div>
            </div>
        </aside>

        <main class="flex-1 flex flex-col min-w-0 bg-[#f8fafc] relative overflow-hidden">
            
            <header class="glass-header sticky top-0 z-20 px-8 py-4">
                <div class="flex items-center justify-between">
                    <div>
                        <h2 class="text-lg font-black text-[#003366] uppercase tracking-tight">Dashboard Kontrol</h2>
                        <p class="text-[10px] text-slate-400 font-bold uppercase tracking-[0.2em]">Unit Dermaga Kertapati</p>
                    </div>

                    <div class="flex items-center gap-6">
                        <button class="relative p-2 text-slate-400 hover:text-[#f37021] transition-colors">
                            <span class="absolute top-2 right-2 w-2 h-2 bg-red-500 rounded-full border-2 border-white"></span>
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"></path></svg>
                        </button>

                        <div class="h-8 w-[1px] bg-slate-200"></div>

                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="flex items-center gap-2 px-4 py-2 bg-red-50 text-red-600 rounded-xl text-[10px] font-black uppercase tracking-widest hover:bg-red-600 hover:text-white transition-all duration-300">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path></svg>
                                Keluar Sistem
                            </button>
                        </form>
                    </div>
                </div>
            </header>

            <div class="flex-1 overflow-y-auto p-8 custom-scrollbar">
                {{ $slot }}
            </div>

            <footer class="px-8 py-3 bg-white border-t border-slate-100 flex justify-between items-center text-[9px] font-bold text-slate-400 uppercase tracking-[0.3em]">
                <div>© 2026 PT Bukit Asam Tbk - Operational Dashboard</div>
                <div class="flex gap-4">
                    <span class="flex items-center gap-1.5"><span class="w-2 h-2 rounded-full bg-green-500"></span> Server Stable</span>
                    <span>v2.4.0-Enterprise</span>
                </div>
            </footer>
        </main>
    </div>

</body>
</html>