<x-app-layout>

    <div class="max-w-7xl mx-auto py-8 px-4 sm:px-6 lg:px-8">

        <div class="flex flex-col sm:flex-row justify-between items-center mb-6 gap-4">
            <div>
                <h2 class="text-2xl font-bold text-gray-800 dark:text-white">
                    Riwayat Barang Keluar
                </h2>
                <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">
                    Daftar seluruh barang yang telah dikeluarkan dari inventaris.
                </p>
            </div>
            
            <a href="{{ route('stock-outs.create') }}" class="btn bg-red-600 hover:bg-red-700 text-white border-none shadow-sm flex items-center gap-2 rounded-lg">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 12H9m12 0a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
                Catat Barang Keluar
            </a>
        </div>

        <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700 overflow-hidden">
            
            <div class="overflow-x-auto">
                <table class="table w-full">
                    
                    <thead class="bg-gray-50 dark:bg-gray-900/50 text-gray-600 dark:text-gray-300 text-sm">
                        <tr>
                            <th class="font-semibold uppercase tracking-wider py-4">Barang</th>
                            <th class="font-semibold uppercase tracking-wider py-4">Tanggal</th>
                            <th class="font-semibold uppercase tracking-wider py-4 text-center">Jumlah</th>
                            <th class="font-semibold uppercase tracking-wider py-4">Keterangan</th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-gray-200 dark:divide-gray-700 text-gray-700 dark:text-gray-300">
                        
                        @forelse($stockOuts as $item)
                        <tr class="hover:bg-gray-50 dark:hover:bg-gray-700/50 transition-colors group">
                            
                            <td class="py-4 font-medium text-gray-900 dark:text-white">
                                {{ $item->product->name }}
                            </td>

                            <td class="py-4 text-sm">
                                {{ $item->transaction_date }}
                            </td>

                            <td class="py-4 text-center">
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-bold bg-red-100 text-red-800 dark:bg-red-900/30 dark:text-red-400">
                                    -{{ $item->quantity }}
                                </span>
                            </td>

                            <td class="py-4 text-sm text-gray-500 dark:text-gray-400">
                                {{ $item->note ?? '-' }}
                            </td>

                        </tr>
                        
                        @empty
                        <tr>
                            <td colspan="4" class="py-12 text-center">
                                <div class="flex flex-col items-center justify-center text-gray-400 dark:text-gray-500">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-12 w-12 mb-4 opacity-50" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4" />
                                    </svg>
                                    <span class="text-base font-medium">Belum ada data barang keluar</span>
                                    <p class="text-sm mt-1">Klik tombol "Catat Barang Keluar" jika ada stok yang didistribusikan.</p>
                                </div>
                            </td>
                        </tr>
                        @endforelse

                    </tbody>
                </table>
            </div>
            
        </div>
        
    </div>

</x-app-layout>