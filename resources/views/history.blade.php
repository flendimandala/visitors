<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-black text-xl text-gray-800 uppercase tracking-tight">Log Histori Kunjungan</h2>
            <div class="flex gap-2">
                <a href="{{ route('export.pdf') }}" class="bg-red-600 text-white px-4 py-2 rounded-lg text-xs font-bold uppercase hover:bg-red-700 transition">PDF</a>
                <a href="{{ route('export.csv') }}" class="bg-green-600 text-white px-4 py-2 rounded-lg text-xs font-bold uppercase hover:bg-green-700 transition">Excel/CSV</a>
            </div>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white p-6 rounded-2xl shadow-sm mb-6 border border-gray-100">
                <form action="{{ route('history') }}" method="GET" class="grid grid-cols-1 md:grid-cols-4 gap-4 items-end">
                    <div>
                        <x-input-label value="Cari Nama/NIK/Instansi" />
                        <x-text-input name="search" value="{{ request('search') }}" placeholder="Ketik pencarian..." class="w-full" />
                    </div>
                    <div>
                        <x-input-label value="Tanggal Mulai" />
                        <x-text-input type="date" name="start_date" value="{{ request('start_date') }}" class="w-full" />
                    </div>
                    <div>
                        <x-input-label value="Tanggal Akhir" />
                        <x-text-input type="date" name="end_date" value="{{ request('end_date') }}" class="w-full" />
                    </div>
                    <div class="flex gap-2">
                        <button type="submit" class="bg-indigo-600 text-white px-6 py-2.5 rounded-xl font-bold hover:bg-indigo-700 transition shadow-md shadow-indigo-100">Filter</button>
                        <a href="{{ route('history') }}" class="bg-gray-100 text-gray-600 px-6 py-2.5 rounded-xl font-bold hover:bg-gray-200 transition">Reset</a>
                    </div>
                </form>
            </div>

            <div class="bg-white shadow-xl sm:rounded-2xl overflow-hidden">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-bold text-gray-500 uppercase">Waktu</th>
                            <th class="px-6 py-3 text-left text-xs font-bold text-gray-500 uppercase">Pengunjung</th>
                            <th class="px-6 py-3 text-left text-xs font-bold text-gray-500 uppercase">Instansi & Tujuan</th>
                            <th class="px-6 py-3 text-center text-xs font-bold text-gray-500 uppercase">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @forelse($visits as $visit)
                        <tr class="hover:bg-gray-50 transition">
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="text-sm font-bold text-gray-900">{{ \Carbon\Carbon::parse($visit->check_in)->format('d M Y') }}</div>
                                <div class="text-xs text-indigo-600 font-mono">{{ \Carbon\Carbon::parse($visit->check_in)->format('H:i') }} - {{ $visit->check_out ? \Carbon\Carbon::parse($visit->check_out)->format('H:i') : '...' }}</div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="text-sm font-black text-gray-800">{{ $visit->visitor->nama }}</div>
                                <div class="text-xs text-gray-500">{{ $visit->visitor_nik }}</div>
                            </td>
                            <td class="px-6 py-4">
                                <div class="text-sm text-gray-700 font-medium">{{ $visit->instansi }}</div>
                                <div class="text-xs text-gray-400 italic">{{ $visit->tujuan }}</div>
                            </td>
                            <td class="px-6 py-4 text-center text-sm">
                                @if($visit->check_out)
                                    <span class="px-3 py-1 bg-green-100 text-green-700 rounded-full font-bold text-[10px] uppercase">Selesai</span>
                                @else
                                    <span class="px-3 py-1 bg-amber-100 text-amber-700 rounded-full font-bold text-[10px] uppercase">Di Dalam</span>
                                @endif
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="4" class="px-6 py-10 text-center text-gray-400">Data tidak ditemukan.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
                <div class="p-6 bg-gray-50 border-t border-gray-100">
                    {{ $visits->links() }}
                </div>
            </div>
        </div>
    </div>
</x-app-layout>