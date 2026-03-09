<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Laporan Mutasi Inventaris') }}
            </h2>
            <a href="{{ route('reports.pdf', request()->all()) }}" target="_blank" class="inline-flex items-center px-4 py-2 bg-red-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-red-700 focus:bg-red-700 active:bg-red-900 focus:outline-none focus:ring-2 focus:ring-red-500 focus:ring-offset-2 transition ease-in-out duration-150">
                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"></path>
                </svg>
                Cetak PDF
            </a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            
            <div class="p-4 sm:p-8 bg-white shadow sm:rounded-lg">
                <form action="{{ route('reports.index') }}" method="GET" class="flex flex-wrap items-end gap-4">
                    <div class="w-full md:w-1/4">
                        <x-input-label for="start_date" value="Dari Tanggal" />
                        <x-text-input id="start_date" name="start_date" type="date" class="mt-1 block w-full" :value="request('start_date')" />
                    </div>
                    <div class="w-full md:w-1/4">
                        <x-input-label for="end_date" value="Sampai Tanggal" />
                        <x-text-input id="end_date" name="end_date" type="date" class="mt-1 block w-full" :value="request('end_date')" />
                    </div>
                    <div class="flex gap-2">
                        <x-primary-button>Filter</x-primary-button>
                        <a href="{{ route('reports.index') }}" class="inline-flex items-center px-4 py-2 bg-gray-200 border border-transparent rounded-md font-semibold text-xs text-gray-700 uppercase tracking-widest hover:bg-gray-300 active:bg-gray-400 transition ease-in-out duration-150">
                            Reset
                        </a>
                    </div>
                </form>
            </div>

            <div class="p-4 sm:p-8 bg-white shadow sm:rounded-lg">
                <h3 class="text-lg font-medium text-gray-900 mb-4 border-b pb-2 flex items-center">
                    <span class="w-2 h-6 bg-green-500 rounded mr-2"></span>
                    Riwayat Barang Masuk
                </h3>
                <div class="overflow-x-auto">
                    <table class="w-full text-sm text-left text-gray-500">
                        <thead class="text-xs text-gray-700 uppercase bg-gray-50">
                            <tr>
                                <th class="px-6 py-3">Waktu</th>
                                <th class="px-6 py-3">Barang</th>
                                <th class="px-6 py-3">Supplier</th>
                                <th class="px-6 py-3">Qty</th>
                                <th class="px-6 py-3">Petugas</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y">
                            @forelse($ins as $in)
                                <tr class="bg-white hover:bg-gray-50">
                                    <td class="px-6 py-4 whitespace-nowrap">{{ $in->datetime }}</td>
                                    <td class="px-6 py-4 font-bold text-gray-800">{{ $in->product->name }}</td>
                                    <td class="px-6 py-4">{{ $in->product->supplier->name ?? '-' }}</td>
                                    <td class="px-6 py-4 text-green-600 font-bold">+{{ $in->qty }}</td>
                                    <td class="px-6 py-4">{{ $in->user->name }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="px-6 py-4 text-center italic">Tidak ada data barang masuk.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="p-4 sm:p-8 bg-white shadow sm:rounded-lg">
                <h3 class="text-lg font-medium text-gray-900 mb-4 border-b pb-2 flex items-center">
                    <span class="w-2 h-6 bg-red-500 rounded mr-2"></span>
                    Riwayat Barang Keluar
                </h3>
                <div class="overflow-x-auto">
                    <table class="w-full text-sm text-left text-gray-500">
                        <thead class="text-xs text-gray-700 uppercase bg-gray-50">
                            <tr>
                                <th class="px-6 py-3">Waktu</th>
                                <th class="px-6 py-3">Barang</th>
                                <th class="px-6 py-3">Qty</th>
                                <th class="px-6 py-3">Petugas</th>
                                <th class="px-6 py-3">Keterangan</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y">
                            @forelse($outs as $out)
                                <tr class="bg-white hover:bg-gray-50">
                                    <td class="px-6 py-4 whitespace-nowrap">{{ $out->datetime }}</td>
                                    <td class="px-6 py-4 font-bold text-gray-800">{{ $out->product->name }}</td>
                                    <td class="px-6 py-4 text-red-600 font-bold">-{{ $out->qty }}</td>
                                    <td class="px-6 py-4">{{ $out->user->name }}</td>
                                    <td class="px-6 py-4 italic text-gray-400 text-xs">{{ $out->note ?? '-' }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="px-6 py-4 text-center italic">Tidak ada data barang keluar.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

        </div>
    </div>
</x-app-layout>