<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Konfirmasi Data Pengunjung') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-5xl mx-auto sm:px-6 lg:px-8">
            
            @if ($errors->any())
                <div class="mb-6 p-4 bg-red-50 border-l-4 border-red-500 text-red-700 rounded-r-lg shadow-sm">
                    <div class="flex items-center mb-2">
                        <svg class="w-5 h-5 mr-2" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"></path></svg>
                        <span class="font-bold">Terjadi Kesalahan:</span>
                    </div>
                    <ul class="list-disc list-inside text-sm ml-7">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div class="bg-white overflow-hidden shadow-xl sm:rounded-2xl">
                
                @if($visitor)
                    <div class="bg-amber-50 border-b border-amber-100 p-4 flex items-center text-amber-800">
                        <svg class="w-6 h-6 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        <p class="text-sm"><strong>Tamu Terdaftar:</strong> NIK ini sudah ada di database. Sistem akan memperbarui data profil secara otomatis.</p>
                    </div>
                @else
                    <div class="bg-blue-50 border-b border-blue-100 p-4 flex items-center text-blue-800">
                        <svg class="w-6 h-6 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        <p class="text-sm"><strong>Tamu Baru:</strong> Berhasil mengekstrak data dari KTP. Silakan lengkapi informasi kunjungan.</p>
                    </div>
                @endif

                <form action="{{ route('visit.store') }}" method="POST" class="p-8">
                    @csrf
                    
                    <div class="flex flex-col lg:flex-row gap-10">
                        <div class="w-full lg:w-1/3">
                            <div class="sticky top-6">
                                <label class="block text-sm font-bold text-gray-700 mb-3 uppercase tracking-wider">Hasil Scan KTP</label>
                                <div class="relative group">
                                    <img src="{{ asset('storage/' . $ocrData['foto_ktp']) }}" 
                                         class="w-full rounded-xl shadow-lg border-4 border-white ring-1 ring-gray-200"
                                         onerror="this.onerror=null;this.src='https://ui-avatars.com/api/?name=KTP+ERROR&color=7F9CF5&background=EBF4FF';">
                                </div>
                                <p class="mt-4 text-xs text-gray-500 leading-relaxed italic">*Pastikan Nama dan NIK sesuai kartu fisik.</p>
                                <input type="hidden" name="foto_ktp" value="{{ $ocrData['foto_ktp'] }}">
                            </div>
                        </div>

                        <div class="w-full lg:w-2/3 space-y-8">
                            <section>
                                <div class="flex items-center mb-5">
                                    <span class="w-8 h-8 bg-indigo-100 text-indigo-600 rounded-full flex items-center justify-center font-bold mr-3">1</span>
                                    <h3 class="text-lg font-black text-gray-800 uppercase tracking-tight">Data Identitas Tamu</h3>
                                </div>

                                <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                                    <div class="md:col-span-2">
                                        <x-input-label for="nik" :value="__('NIK (16 Digit)')" class="font-bold" />
                                        <x-text-input id="nik" name="nik" type="text" class="mt-1 block w-full bg-gray-50 font-mono text-lg tracking-widest text-indigo-700" 
                                            :value="old('nik', $ocrData['nik'])" 
                                            oninput="this.value = this.value.replace(/[^0-9]/g, '').substring(0, 16)" required />
                                    </div>

                                    <div class="md:col-span-2">
                                        <x-input-label for="nama" :value="__('Nama Lengkap')" class="font-bold" />
                                        <x-text-input id="nama" name="nama" type="text" class="mt-1 block w-full focus:ring-indigo-500 font-semibold uppercase" 
                                            :value="old('nama', $ocrData['nama'])" 
                                            oninput="this.value = this.value.toUpperCase()" required />
                                    </div>

                                    <div class="md:col-span-2">
                                        <x-input-label for="alamat" :value="__('Alamat')" class="font-bold" />
                                        <textarea id="alamat" name="alamat" rows="2" class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-xl" required>{{ old('alamat', $ocrData['alamat']) }}</textarea>
                                    </div>

                                    <div>
                                        <x-input-label :value="__('RT / RW')" class="font-bold" />
                                        <div class="flex items-center space-x-2">
                                            <x-text-input name="rt" type="text" class="mt-1 block w-full text-center" placeholder="RT" :value="old('rt', $ocrData['rt'])" />
                                            <span class="text-gray-400">/</span>
                                            <x-text-input name="rw" type="text" class="mt-1 block w-full text-center" placeholder="RW" :value="old('rw', $ocrData['rw'])" />
                                        </div>
                                    </div>

                                    <div>
                                        <x-input-label for="kelurahan_desa" :value="__('Kelurahan')" class="font-bold" />
                                        <x-text-input name="kelurahan_desa" type="text" class="mt-1 block w-full" :value="old('kelurahan_desa', $ocrData['kelurahan_desa'])" />
                                    </div>
                                </div>
                            </section>

                            <section class="bg-indigo-50 p-6 rounded-2xl border border-indigo-100">
                                <div class="flex items-center mb-5">
                                    <span class="w-8 h-8 bg-indigo-600 text-white rounded-full flex items-center justify-center font-bold mr-3 shadow-md">2</span>
                                    <h3 class="text-lg font-black text-gray-800 uppercase tracking-tight">Informasi Kunjungan</h3>
                                </div>

                                <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                                    <div class="md:col-span-2">
                                        <x-input-label for="instansi" :value="__('Asal Instansi / Perusahaan')" class="font-bold text-indigo-900" />
                                        <x-text-input id="instansi" name="instansi" type="text" class="mt-1 block w-full border-indigo-200 uppercase" 
                                            placeholder="Contoh: PT. KAI" :value="old('instansi')" required />
                                    </div>

                                    <div class="md:col-span-2">
                                        <x-input-label for="tujuan" :value="__('Tujuan Kunjungan')" class="font-bold text-indigo-900" />
                                        <x-text-input id="tujuan" name="tujuan" type="text" class="mt-1 block w-full border-indigo-200" 
                                            placeholder="Contoh: Koordinasi Operasional" :value="old('tujuan')" required />
                                    </div>
                                </div>
                            </section>

                            <input type="hidden" name="ttl" value="{{ $ocrData['ttl'] }}">
                            <input type="hidden" name="jenis_kelamin" value="{{ $ocrData['jenis_kelamin'] }}">
                            <input type="hidden" name="kecamatan" value="{{ $ocrData['kecamatan'] }}">
                            <input type="hidden" name="agama" value="{{ $ocrData['agama'] }}">
                            <input type="hidden" name="pekerjaan" value="{{ $ocrData['pekerjaan'] }}">

                            <div class="flex flex-col sm:flex-row items-center justify-end gap-4 pt-6 border-t border-gray-100">
                                <a href="{{ route('scan.index') }}" class="text-sm text-gray-500 hover:text-gray-700 font-semibold transition">Batal</a>
                                <button type="submit" class="w-full sm:w-auto px-10 py-4 bg-green-600 text-white rounded-xl font-black uppercase tracking-widest hover:bg-green-700 transition shadow-lg shadow-green-200">
                                    Konfirmasi & Check-In
                                </button>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>