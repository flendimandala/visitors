<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Log Riwayat Kunjungan Tamu - Kertapati Port') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            
            <div class="bg-white p-6 shadow-sm sm:rounded-2xl mb-6 border border-gray-100">
                <form action="{{ route('management.history') }}" method="GET" class="flex flex-col md:flex-row gap-4">
                    <div class="flex-1">
                        <x-input-label for="search" :value="__('Cari Nama / NIK')" />
                        <x-text-input id="search" name="search" type="text" class="mt-1 block w-full" :value="request('search')" placeholder="Ketik nama atau NIK..." />
                    </div>
                    <div class="w-full md:w-48">
                        <x-input-label for="date" :value="__('Filter Tanggal')" />
                        <x-text-input id="date" name="date" type="date" class="mt-1 block w-full" :value="request('date')" />
                    </div>
                    <div class="flex items-end space-x-2">
                        <button type="submit" class="bg-indigo-600 text-white px-6 py-2 rounded-lg font-bold hover:bg-indigo-700 transition shadow-md">
                            Cari
                        </button>
                        <a href="{{ route('management.history') }}" class="bg-gray-100 text-gray-600 px-6 py-2 rounded-lg font-bold hover:bg-gray-200 transition">
                            Reset
                        </a>
                    </div>
                </form>
            </div>

            <div class="bg-white shadow-xl sm:rounded-2xl border border-gray-100 overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50 text-gray-500">
                            <tr>
                                <th class="px-6 py-4 text-left text-xs font-bold uppercase tracking-wider">Waktu</th>
                                <th class="px-6 py-4 text-left text-xs font-bold uppercase tracking-wider">Identitas Tamu</th>
                                <th class="px-6 py-4 text-left text-xs font-bold uppercase tracking-wider">Tujuan & Instansi</th>
                                <th class="px-6 py-4 text-left text-xs font-bold uppercase tracking-wider">Status</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-100">
                            @forelse($visits as $visit)
                                <tr class="hover:bg-gray-50 transition-colors">
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="text-sm font-bold text-gray-900">{{ \Carbon\Carbon::parse($visit->check_in)->format('d M Y') }}</div>
                                        <div class="text-xs text-gray-500">{{ \Carbon\Carbon::parse($visit->check_in)->format('H:i') }} - {{ $visit->check_out ? \Carbon\Carbon::parse($visit->check_out)->format('H:i') : 'Aktif' }}</div>
                                    </td>
                                    <td class="px-6 py-4">
                                        <div class="text-sm font-black text-gray-900">{{ $visit->visitor->nama }}</div>
                                        <div class="text-xs text-gray-500">{{ $visit->visitor_nik }}</div>
                                    </td>
                                    <td class="px-6 py-4">
                                        <div class="text-sm text-gray-800">{{ $visit->tujuan }}</div>
                                        <div class="text-xs font-bold text-indigo-600 uppercase">{{ $visit->instansi }}</div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        @if($visit->check_out)
                                            <span class="px-3 py-1 bg-gray-100 text-gray-600 rounded-full text-xs font-bold">Selesai</span>
                                        @else
                                            <span class="px-3 py-1 bg-green-100 text-green-700 rounded-full text-xs font-bold animate-pulse">Di Dalam</span>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="px-6 py-10 text-center text-gray-400 font-medium italic">Data kunjungan tidak ditemukan.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                <div class="p-6 bg-gray-50 border-t border-gray-100">
                    {{ $visits->appends(request()->input())->links() }}
                </div>
            </div>

        </div>
    </div>
</x-app-layout>