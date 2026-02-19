<!DOCTYPE html>
<html lang="id" x-data="{ navShrink: false }" @scroll.window="navShrink = (window.pageYOffset > 50)">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>VMS PTBA - Smart Visitor Management</title>

    <link rel="icon" href="{{ asset('images/logoptba.png') }}" type="image/png">
    
    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        body { font-family: 'Poppins', sans-serif; }
        html { scroll-padding-top: 5rem; scroll-behavior: smooth; }
        
        .bg-ptba-navy { background-color: #003366; }
        .text-ptba-navy { color: #003366; }
        .bg-ptba-orange { background-color: #f37021; }
        .text-ptba-orange { color: #f37021; }
    </style>
</head>

<body class="bg-gray-50 text-gray-800 antialiased">

    <nav class="fixed top-0 left-0 w-full z-50 transition-all duration-300" 
         :class="navShrink ? 'bg-white/95 backdrop-blur-md shadow-lg py-3' : 'bg-transparent py-6'">
        
        <div class="max-w-7xl mx-auto px-6 flex items-center justify-between">
            <a href="/" class="flex items-center gap-3">
                <img src="{{ asset('images/logoptba.png') }}" class="transition-all duration-300" :class="navShrink ? 'h-8' : 'h-10'">
                <div class="flex flex-col border-l border-gray-400 pl-3">
                    <span class="font-black text-xl leading-none transition-colors duration-300" 
                          :class="navShrink ? 'text-ptba-navy' : 'text-white'">
                        VMS <span class="text-ptba-orange">PTBA</span>
                    </span>
                    <span class="text-[8px] font-bold tracking-[0.2em] uppercase" :class="navShrink ? 'text-gray-500' : 'text-gray-300'">Dermaga Kertapati</span>
                </div>
            </a>

            <div class="hidden md:flex items-center gap-8 font-semibold transition-colors duration-300"
                  :class="navShrink ? 'text-gray-600' : 'text-white/90'">
                <a href="#about" class="hover:text-ptba-orange transition">Sistem</a>
                <a href="#prosedur" class="hover:text-ptba-orange transition">Prosedur</a>
                <a href="#stats" class="hover:text-ptba-orange transition">Monitoring</a>
                @guest
                    <a href="{{ route('login') }}" class="hover:text-ptba-orange transition">Masuk</a>
                    <a href="{{ route('register') }}" class="px-6 py-2.5 rounded-xl bg-ptba-orange text-white font-bold hover:bg-orange-600 hover:shadow-lg transition transform hover:-translate-y-0.5">
                        Daftar Akses
                    </a>
                @else
                    <a href="{{ route('dashboard') }}" class="px-6 py-2.5 rounded-xl bg-ptba-navy text-white font-bold hover:bg-blue-800 shadow-lg transition">
                        Buka Dashboard
                    </a>
                @endguest
            </div>
        </div>
    </nav>

    <section class="relative h-screen min-h-[700px] flex items-center justify-center bg-cover bg-center bg-fixed" 
             style="background-image: url('{{ asset('images/potologin.jpeg') }}')">
        
        <div class="absolute inset-0 bg-gradient-to-br from-[#003366]/90 via-[#003366]/70 to-transparent"></div>

        <div class="relative z-10 text-center text-white px-6 max-w-5xl mx-auto mt-16">
            <span class="inline-block py-2 px-4 rounded-full bg-white/10 border border-white/20 text-orange-300 text-[10px] font-bold uppercase tracking-[0.3em] mb-8 backdrop-blur-sm">
                Smart Logistics & Security Management
            </span>
            
            <h1 class="text-5xl md:text-7xl font-black leading-tight mb-8 drop-shadow-2xl">
                Digitalisasi Monitoring <br>
                <span class="text-ptba-orange">Tamu & Operasional</span>
            </h1>

            <p class="text-lg md:text-xl text-blue-100/80 mb-12 max-w-3xl mx-auto leading-relaxed font-light">
                Meningkatkan standar keamanan dan efisiensi data pengunjung di Unit Dermaga Kertapati melalui sistem manajemen digital terintegrasi.
            </p>

            <div class="flex flex-col sm:flex-row justify-center gap-5">
                <a href="{{ route('login') }}" class="px-10 py-4 bg-ptba-orange hover:bg-orange-600 text-white font-bold rounded-2xl shadow-2xl shadow-orange-500/30 transition transform hover:-translate-y-1 flex items-center justify-center gap-3">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1"></path></svg>
                    Masuk Ke Sistem
                </a>
                <a href="#about" class="px-10 py-4 bg-white/10 backdrop-blur-md border border-white/30 hover:bg-white/20 text-white font-bold rounded-2xl transition flex items-center justify-center gap-2">
                    Pelajari Prosedur
                </a>
            </div>

            <div class="mt-20 grid grid-cols-2 md:grid-cols-4 gap-8 border-t border-white/10 pt-10 max-w-4xl mx-auto">
                <div>
                    <div class="text-3xl font-black text-ptba-orange tracking-tighter">24/7</div>
                    <div class="text-[10px] font-bold text-blue-200 uppercase tracking-widest mt-1">Monitoring</div>
                </div>
                <div>
                    <div class="text-3xl font-black text-ptba-orange tracking-tighter">Realtime</div>
                    <div class="text-[10px] font-bold text-blue-200 uppercase tracking-widest mt-1">Data Update</div>
                </div>
                <div>
                    <div class="text-3xl font-black text-ptba-orange tracking-tighter">Secure</div>
                    <div class="text-[10px] font-bold text-blue-200 uppercase tracking-widest mt-1">Encrypted</div>
                </div>
                <div>
                    <div class="text-3xl font-black text-ptba-orange tracking-tighter">Paperless</div>
                    <div class="text-[10px] font-bold text-blue-200 uppercase tracking-widest mt-1">Digital Log</div>
                </div>
            </div>
        </div>
    </section>

    <section id="about" class="py-24 bg-white">
        <div class="max-w-7xl mx-auto px-6 grid md:grid-cols-2 gap-16 items-center">
            <div class="order-2 md:order-1 relative">
                <div class="absolute -inset-4 bg-ptba-navy rounded-3xl opacity-5 blur-2xl transform -rotate-3"></div>
                <img src="{{ asset('images/potologin.jpeg') }}" class="relative w-full h-[400px] object-cover rounded-3xl shadow-2xl">
                <div class="absolute -bottom-6 -right-6 bg-ptba-orange p-8 rounded-2xl shadow-xl text-white hidden lg:block">
                    <p class="text-4xl font-black">100%</p>
                    <p class="text-[10px] font-bold uppercase tracking-widest">Digital Process</p>
                </div>
            </div>
            <div class="order-1 md:order-2">
                <span class="text-ptba-orange font-black tracking-[0.3em] uppercase text-xs mb-4 block italic">Digital Transformation</span>
                <h2 class="text-4xl font-black text-ptba-navy mb-8 leading-tight">Pengelolaan Pengunjung <br>Kertapati Lebih Modern</h2>
                <p class="text-gray-500 leading-relaxed text-lg mb-8">
                    VMS PTBA hadir untuk menghilangkan birokrasi kertas dan mempercepat proses pendaftaran pengunjung tanpa mengurangi standar keamanan perusahaan.
                </p>

                <div class="grid grid-cols-1 gap-6">
                    <div class="flex items-start gap-4">
                        <div class="w-10 h-10 rounded-xl bg-blue-50 text-ptba-navy flex items-center justify-center shrink-0">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        </div>
                        <div>
                            <h4 class="font-bold text-ptba-navy uppercase text-sm tracking-wide">Otorisasi Cepat</h4>
                            <p class="text-xs text-gray-400 mt-1">Persetujuan akses dilakukan secara digital oleh kepala unit terkait.</p>
                        </div>
                    </div>
                    <div class="flex items-start gap-4">
                        <div class="w-10 h-10 rounded-xl bg-orange-50 text-ptba-orange flex items-center justify-center shrink-0">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path></svg>
                        </div>
                        <div>
                            <h4 class="font-bold text-ptba-navy uppercase text-sm tracking-wide">Keamanan Berlapis</h4>
                            <p class="text-xs text-gray-400 mt-1">Database terenkripsi dengan audit log yang tercatat detail.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <footer class="bg-[#001a33] text-white py-16">
        <div class="max-w-7xl mx-auto px-6 grid grid-cols-1 md:grid-cols-3 gap-16">
            <div class="col-span-1 md:col-span-1">
                <a href="/" class="flex items-center gap-3 mb-6">
                    <img src="{{ asset('images/logoptba.png') }}" class="h-10 w-auto brightness-0 invert">
                    <span class="font-black text-xl tracking-tighter">VMS <span class="text-ptba-orange">PTBA</span></span>
                </a>
                <p class="text-blue-100/50 text-sm leading-relaxed mb-6">
                    Sistem Manajemen Pengunjung Digital Unit Dermaga Kertapati. <br>
                    Bagian dari ekosistem digital PT Bukit Asam Tbk.
                </p>
                <div class="flex gap-3">
                    <div class="w-2 h-2 rounded-full bg-green-500"></div>
                    <span class="text-[10px] font-bold text-blue-200 uppercase tracking-[0.2em]">All Systems Operational</span>
                </div>
            </div>

            <div>
                <h4 class="font-black text-sm mb-6 text-ptba-orange uppercase tracking-widest">Internal Links</h4>
                <ul class="space-y-4">
                    <li><a href="#" class="text-blue-100/60 hover:text-white transition text-xs font-bold uppercase tracking-widest">Kebijakan Keamanan</a></li>
                    <li><a href="#" class="text-blue-100/60 hover:text-white transition text-xs font-bold uppercase tracking-widest">Panduan Staff</a></li>
                    <li><a href="{{ route('login') }}" class="text-blue-100/60 hover:text-white transition text-xs font-bold uppercase tracking-widest">Login Portal</a></li>
                </ul>
            </div>

            <div>
                <h4 class="font-black text-sm mb-6 text-ptba-orange uppercase tracking-widest">Hubungi Kami</h4>
                <p class="text-blue-100/60 text-xs leading-loose font-bold uppercase tracking-widest">
                    Unit Dermaga Kertapati <br>
                    Kota Palembang, Sumatera Selatan <br>
                    Indonesia
                </p>
                <p class="text-ptba-orange text-xs mt-6 font-black tracking-widest">it.support@ptba.co.id</p>
            </div>
        </div>
        <div class="max-w-7xl mx-auto px-6 border-t border-white/5 mt-16 pt-8 text-center">
            <p class="text-[9px] font-bold text-white/20 uppercase tracking-[0.5em]">© 2026 PT BUKIT ASAM Tbk. ENERGY FOR THE FUTURE.</p>
        </div>
    </footer>

</body>
</html>