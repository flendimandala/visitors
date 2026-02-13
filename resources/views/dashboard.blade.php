<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('VMS PTBA Kertapati - Overview') }}
            </h2>
            <div class="flex items-center space-x-2">
                <span class="text-sm text-gray-500 mr-2 hidden md:block italic">Download Laporan:</span>
                <a href="{{ route('visits.export') }}" class="inline-flex items-center px-3 py-2 bg-green-600 border border-transparent rounded-md font-bold text-xs text-white uppercase tracking-widest hover:bg-green-700 transition ease-in-out duration-150 shadow-sm">
                    Excel
                </a>
                <a href="{{ route('visits.pdf') }}" target="_blank" class="inline-flex items-center px-3 py-2 bg-red-600 border border-transparent rounded-md font-bold text-xs text-white uppercase tracking-widest hover:bg-red-700 transition ease-in-out duration-150 shadow-sm">
                    PDF Preview
                </a>
            </div>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            
            <div class="bg-white overflow-hidden shadow-xl sm:rounded-2xl p-6 mb-8 border border-gray-100">
                <div class="flex items-center justify-between mb-4">
                    <h3 class="text-lg font-black text-gray-800 uppercase tracking-tight">Tren Kunjungan (7 Hari Terakhir)</h3>
                    <span class="text-xs font-bold text-indigo-600 bg-indigo-50 px-3 py-1 rounded-full border border-indigo-100">Live Data</span>
                </div>
                <div class="h-64">
                    <canvas id="visitorChart"></canvas>
                </div>
            </div>

            <div class="mb-6">
                <h3 class="text-lg font-bold text-gray-700 border-b-2 border-indigo-500 inline-block pb-1">Ringkasan Aktivitas Port</h3>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
                <div class="bg-white overflow-hidden shadow-md sm:rounded-lg p-6 border-t-4 border-blue-500 hover:shadow-lg transition">
                    <div class="flex items-center">
                        <div class="p-3 rounded-full bg-blue-100 text-blue-600 mr-4">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path></svg>
                        </div>
                        <div>
                            <p class="text-sm text-gray-500 uppercase font-bold tracking-wider">Tamu Hari Ini</p>
                            <p class="text-3xl font-black text-gray-800">{{ $stats['total_tamu_hari_ini'] }} <span class="text-sm font-normal text-gray-400">Orang</span></p>
                        </div>
                    </div>
                </div>

                <div class="bg-white overflow-hidden shadow-md sm:rounded-lg p-6 border-t-4 border-green-500 hover:shadow-lg transition">
                    <div class="flex items-center">
                        <div class="p-3 rounded-full bg-green-100 text-green-600 mr-4">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.040L3 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622l-1.382-3.016z"></path></svg>
                        </div>
                        <div>
                            <p class="text-sm text-gray-500 uppercase font-bold tracking-wider">Tamu Aktif</p>
                            <p class="text-3xl font-black text-green-600">{{ $stats['tamu_aktif'] }} <span class="text-sm font-normal text-gray-400">Di Dalam</span></p>
                        </div>
                    </div>
                </div>

                <div class="bg-white overflow-hidden shadow-md sm:rounded-lg p-6 border-t-4 border-orange-500 hover:shadow-lg transition">
                    <div class="flex items-center">
                        <div class="p-3 rounded-full bg-orange-100 text-orange-600 mr-4">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                        </div>
                        <div>
                            <p class="text-sm text-gray-500 uppercase font-bold tracking-wider">Minggu Ini</p>
                            <p class="text-3xl font-black text-gray-800">{{ $stats['total_kunjungan_minggu_ini'] }} <span class="text-sm font-normal text-gray-400">Total</span></p>
                        </div>
                    </div>
                </div>
            </div>

            @if(Auth::user()->role === 'security')
            <div class="relative overflow-hidden bg-gradient-to-r from-indigo-800 to-indigo-600 shadow-xl sm:rounded-2xl p-10 text-white">
                <div class="relative z-10 flex flex-col md:flex-row items-center justify-between">
                    <div class="text-center md:text-left mb-6 md:mb-0">
                        <h3 class="text-3xl font-extrabold mb-2">Sistem Verifikasi KTP</h3>
                        <p class="text-indigo-100 text-lg max-w-md">Lakukan pemindaian KTP pengunjung untuk keamanan dan pendataan otomatis area pelabuhan.</p>
                    </div>
                    <div>
                        <a href="{{ route('scan.index') }}" class="inline-flex items-center px-8 py-4 bg-white text-indigo-700 rounded-xl font-black uppercase tracking-wider hover:bg-indigo-50 transform hover:scale-105 transition shadow-2xl">
                            <svg class="w-6 h-6 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v1m6 11h2m-6 0h-2v4m0-11v3m0 0h.01M12 12h4.01M16 20h4M4 12h4m12 0h.01M5 8h2a1 1 0 001-1V5a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1zm12 0h2a1 1 0 001-1V5a1 1 0 00-1-1h-2a1 1 0 00-1 1v2a1 1 0 001 1zM5 20h2a1 1 0 001-1v-2a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1z"></path></svg>
                            Mulai Scan Sekarang
                        </a>
                    </div>
                </div>
            </div>
            @endif
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const ctx = document.getElementById('visitorChart').getContext('2d');
            new Chart(ctx, {
                type: 'line',
                data: {
                    labels: {!! json_encode($chartLabels) !!},
                    datasets: [{
                        label: 'Jumlah Pengunjung',
                        data: {!! json_encode($chartData) !!},
                        borderColor: '#4f46e5',
                        backgroundColor: 'rgba(79, 70, 229, 0.1)',
                        borderWidth: 3,
                        fill: true,
                        tension: 0.4,
                        pointRadius: 5,
                        pointBackgroundColor: '#4f46e5'
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: { legend: { display: false } },
                    scales: {
                        y: { beginAtZero: true, ticks: { stepSize: 1, color: '#9ca3af' }, grid: { borderDash: [5, 5] } },
                        x: { ticks: { color: '#9ca3af' }, grid: { display: false } }
                    }
                }
            });
        });
    </script>
</x-app-layout>