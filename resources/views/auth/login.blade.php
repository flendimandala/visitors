<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login | VMS PTBA Kertapati</title>

    <link rel="icon" type="image/png" href="{{ asset('images/logoptba.png') }}">
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    
    <style>
        body { font-family: 'Inter', sans-serif; }
        .bg-navy-ptba { background-color: #003366; }
        .text-orange-ptba { color: #f37021; }
        
        /* Efek Shadow Premium */
        .premium-shadow {
            box-shadow: 0 10px 15px -3px rgba(0, 51, 102, 0.05), 0 4px 6px -2px rgba(0, 51, 102, 0.03);
        }

        /* Animasi halu pada tombol */
        .btn-premium {
            background: linear-gradient(135deg, #003366 0%, #002244 100%);
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
        }
        .btn-premium:hover {
            background: linear-gradient(135deg, #f37021 0%, #d65a12 100%);
            transform: translateY(-2px);
            box-shadow: 0 10px 20px rgba(243, 112, 33, 0.3);
        }
    </style>
</head>
<body class="bg-[#fcfdfe] overflow-hidden">

    <div class="min-h-screen flex flex-col lg:flex-row">
        
        <div class="hidden lg:flex w-full lg:w-[62%] relative overflow-hidden">
            <img src="{{ asset('images/potologin.jpeg') }}" 
                 class="absolute inset-0 w-full h-full object-cover scale-105" alt="PTBA Kertapati">
            
            <div class="absolute inset-0 bg-gradient-to-r from-[#001A33]/95 via-[#001A33]/60 to-transparent"></div>

            <div class="relative z-10 w-full h-full flex flex-col justify-between p-20">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-1 bg-[#f37021]"></div>
                    <span class="text-white/60 font-medium tracking-[0.4em] text-[10px] uppercase">Corporate Security Portal</span>
                </div>

                <div class="max-w-2xl">
                    <h2 class="text-white text-8xl font-extrabold leading-[0.85] tracking-tighter mb-8">
                        VMS<br><span class="text-[#f37021]">DIGITAL.</span>
                    </h2>
                    <p class="text-white/60 text-xl font-light leading-relaxed max-w-md border-l-2 border-white/20 pl-6">
                        Inovasi pendataan pengunjung terpadu untuk efisiensi operasional di <span class="text-white font-semibold">Dermaga Kertapati.</span>
                    </p>
                </div>

                <div class="flex items-center gap-4">
                    <span class="text-white/30 text-xs font-medium uppercase tracking-widest">Powered by Bukit Asam Technology</span>
                </div>
            </div>
        </div>

        <div class="w-full lg:w-[38%] flex flex-col items-center justify-center p-10 bg-white shadow-[-20px_0_50px_rgba(0,0,0,0.02)] z-20">
            
            <div class="w-full max-w-sm">
                <div class="flex justify-center mb-14">
                    <div class="relative p-2">
                        <img src="{{ asset('images/logoptba.png') }}" class="h-16 w-auto" alt="Logo PTBA">
                    </div>
                </div>

                <div class="mb-10 text-center lg:text-left">
                    <h3 class="text-3xl font-bold text-[#003366] tracking-tight">Login Staff</h3>
                    <p class="text-gray-400 text-sm mt-2">Gunakan akun resmi perusahaan untuk masuk.</p>
                </div>

                @if (session('status'))
                    <div class="mb-6 p-4 bg-blue-50 text-blue-700 rounded-xl border border-blue-100 text-xs font-bold uppercase tracking-wider">
                        {{ session('status') }}
                    </div>
                @endif

                <form method="POST" action="{{ route('login') }}" class="space-y-6">
                    @csrf

                    <div class="group">
                        <label class="text-[10px] font-bold text-gray-500 uppercase tracking-widest mb-2 block ml-1 transition-colors group-focus-within:text-[#f37021]">Email Alamat</label>
                        <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus
                            class="w-full px-5 py-4 bg-gray-50 border border-gray-100 rounded-xl text-sm font-semibold text-[#003366] focus:bg-white focus:border-[#003366] outline-none transition-all duration-300 premium-shadow placeholder:text-gray-300"
                            placeholder="username@ptba.co.id">
                        @error('email') <p class="text-red-500 text-[10px] font-bold mt-2 ml-1">{{ $message }}</p> @enderror
                    </div>

                    <div class="group">
                        <div class="flex justify-between items-center mb-2 ml-1">
                            <label class="text-[10px] font-bold text-gray-500 uppercase tracking-widest transition-colors group-focus-within:text-[#f37021]">Password</label>
                        </div>
                        <input id="password" type="password" name="password" required
                            class="w-full px-5 py-4 bg-gray-50 border border-gray-100 rounded-xl text-sm font-semibold text-[#003366] focus:bg-white focus:border-[#003366] outline-none transition-all duration-300 premium-shadow placeholder:text-gray-300"
                            placeholder="••••••••">
                    </div>

                    <div class="flex items-center justify-between py-2">
                        <label class="flex items-center cursor-pointer">
                            <input type="checkbox" name="remember" class="w-4 h-4 rounded border-gray-300 text-[#003366] focus:ring-[#003366] transition-all">
                            <span class="ml-2 text-xs font-medium text-gray-400">Tetap Masuk</span>
                        </label>
                        @if (Route::has('password.request'))
                            <a href="{{ route('password.request') }}" class="text-xs font-bold text-[#003366] hover:text-[#f37021] transition-colors">Lupa Password?</a>
                        @endif
                    </div>

                    <button type="submit" 
                        class="btn-premium w-full text-white font-bold py-5 rounded-xl text-xs uppercase tracking-[0.3em] flex items-center justify-center gap-3 overflow-hidden shadow-lg shadow-blue-900/10">
                        <span>Otorisasi Akses</span>
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"></path></svg>
                    </button>
                </form>

                <div class="mt-24 pt-8 border-t border-gray-50">
                    <div class="flex flex-col items-center gap-2">
                        <p class="text-[9px] font-bold text-gray-300 uppercase tracking-[0.4em]">PT Bukit Asam Tbk</p>
                        <p class="text-[9px] font-bold text-gray-200 uppercase tracking-[0.2em]">Kertapati Unit Digitalization &copy; 2026</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

</body>
</html>