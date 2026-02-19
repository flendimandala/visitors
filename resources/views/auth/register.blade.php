<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register Staff | VMS PTBA</title>

    <link rel="icon" type="image/png" href="{{ asset('images/logoptba.png') }}">
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; background-color: #f8fafc; }
        .ptba-gradient-text {
            background: linear-gradient(to right, #003366, #f37021);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }
        .input-focus-effect:focus {
            border-color: #f37021;
            box-shadow: 0 0 0 4px rgba(243, 112, 33, 0.1);
        }
    </style>
</head>
<body class="min-h-screen flex items-center justify-center p-6">

    <div class="fixed top-0 left-0 w-full h-full -z-10 overflow-hidden">
        <div class="absolute top-[-10%] right-[-5%] w-96 h-96 bg-[#003366]/5 rounded-full blur-3xl"></div>
        <div class="absolute bottom-[-10%] left-[-5%] w-[500px] h-[500px] bg-[#f37021]/5 rounded-full blur-3xl"></div>
    </div>

    <div class="w-full max-w-4xl bg-white rounded-[2.5rem] shadow-[0_20px_50px_rgba(0,51,102,0.08)] flex flex-col md:flex-row overflow-hidden border border-gray-50">
        
        <div class="w-full md:w-5/12 bg-gray-50 p-10 flex flex-col justify-between border-r border-gray-100">
            <div>
                <img src="{{ asset('images/logoptba.png') }}" class="h-12 w-auto mb-10" alt="Logo PTBA">
                <h2 class="text-3xl font-extrabold text-[#003366] leading-tight mb-4">
                    Bergabung dengan <br><span class="ptba-gradient-text">VMS Digital.</span>
                </h2>
                <p class="text-gray-500 text-sm leading-relaxed">
                    Daftarkan akun staff Anda untuk mengelola akses tamu dan operasional Dermaga Kertapati secara profesional.
                </p>
            </div>

            <div class="mt-10">
                <div class="flex items-center gap-3 mb-4">
                    <div class="w-8 h-8 rounded-full bg-[#003366]/10 flex items-center justify-center text-[#003366]">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                    </div>
                    <span class="text-xs font-bold text-gray-600">Terintegrasi Sistem Pusat</span>
                </div>
                <div class="flex items-center gap-3">
                    <div class="w-8 h-8 rounded-full bg-[#f37021]/10 flex items-center justify-center text-[#f37021]">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path></svg>
                    </div>
                    <span class="text-xs font-bold text-gray-600">Keamanan Data Terjamin</span>
                </div>
            </div>

            <div class="mt-10 pt-6 border-t border-gray-200">
                <p class="text-[10px] font-bold text-gray-400 uppercase tracking-widest">Punya akun?</p>
                <a href="{{ route('login') }}" class="text-sm font-bold text-[#003366] hover:text-[#f37021] transition-colors">Login di sini &rarr;</a>
            </div>
        </div>

        <div class="w-full md:w-7/12 p-10 lg:p-14">
            <h3 class="text-xl font-bold text-[#003366] mb-8">Pembuatan Akun Baru</h3>

            <form method="POST" action="{{ route('register') }}" class="grid grid-cols-1 md:grid-cols-2 gap-5">
                @csrf

                <div class="md:col-span-2 space-y-2">
                    <label class="text-[10px] font-black text-gray-400 uppercase tracking-widest ml-1">Nama Lengkap</label>
                    <input id="name" type="text" name="name" :value="old('name')" required autofocus
                        class="w-full px-5 py-3.5 bg-gray-50 border border-gray-200 rounded-xl text-sm font-semibold text-[#003366] outline-none transition-all input-focus-effect"
                        placeholder="Masukkan nama sesuai ID">
                    <x-input-error :messages="$errors->get('name')" class="mt-2" />
                </div>

                <div class="md:col-span-2 space-y-2">
                    <label class="text-[10px] font-black text-gray-400 uppercase tracking-widest ml-1">Email Perusahaan</label>
                    <input id="email" type="email" name="email" :value="old('email')" required
                        class="w-full px-5 py-3.5 bg-gray-50 border border-gray-200 rounded-xl text-sm font-semibold text-[#003366] outline-none transition-all input-focus-effect"
                        placeholder="staff@ptba.co.id">
                    <x-input-error :messages="$errors->get('email')" class="mt-2" />
                </div>

                <div class="space-y-2">
                    <label class="text-[10px] font-black text-gray-400 uppercase tracking-widest ml-1">Password</label>
                    <input id="password" type="password" name="password" required
                        class="w-full px-5 py-3.5 bg-gray-50 border border-gray-200 rounded-xl text-sm font-semibold text-[#003366] outline-none transition-all input-focus-effect"
                        placeholder="••••••••">
                    <x-input-error :messages="$errors->get('password')" class="mt-2" />
                </div>

                <div class="space-y-2">
                    <label class="text-[10px] font-black text-gray-400 uppercase tracking-widest ml-1">Konfirmasi</label>
                    <input id="password_confirmation" type="password" name="password_confirmation" required
                        class="w-full px-5 py-3.5 bg-gray-50 border border-gray-200 rounded-xl text-sm font-semibold text-[#003366] outline-none transition-all input-focus-effect"
                        placeholder="••••••••">
                    <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
                </div>

                <div class="md:col-span-2 pt-4">
                    <button type="submit" 
                        class="w-full bg-[#003366] text-white font-bold py-4 rounded-xl text-xs uppercase tracking-[0.2em] hover:bg-[#002244] transition-all shadow-lg shadow-blue-900/10 flex items-center justify-center gap-2 group">
                        Daftar Akun Staff
                        <svg class="w-4 h-4 group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"></path></svg>
                    </button>
                </div>
            </form>

            <p class="mt-10 text-center text-[9px] text-gray-400 font-bold uppercase tracking-[0.3em]">
                PT Bukit Asam Tbk - Unit Kertapati &copy; 2026
            </p>
        </div>
    </div>

</body>
</html>