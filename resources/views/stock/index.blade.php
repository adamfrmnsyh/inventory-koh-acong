<x-app-layout>

    <div class="max-w-7xl mx-auto py-8 px-4 sm:px-6 lg:px-8">

        <div class="flex flex-col sm:flex-row justify-between items-center mb-6 gap-4">
            <div>
                <h2 class="text-2xl font-bold text-gray-800 dark:text-white">
                    Stok Barang Saat Ini
                </h2>
                <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">
                    Pantau ketersediaan seluruh stok barang secara real-time.
                </p>
            </div>
            
        </div>

        <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700 overflow-hidden">
            
            <div class="overflow-x-auto">
                <table class="table w-full">
                    
                    <thead class="bg-gray-50 dark:bg-gray-900/50 text-gray-600 dark:text-gray-300 text-sm">
                        <tr>
                            <th class="font-semibold uppercase tracking-wider py-4">Kode Barang</th>
                            <th class="font-semibold uppercase tracking-wider py-4">Nama Produk</th>
                            <th class="font-semibold uppercase tracking-wider py-4 text-center">Masuk</th>
                            <th class="font-semibold uppercase tracking-wider py-4 text-center">Keluar</th>
                            <th class="font-semibold uppercase tracking-wider py-4 text-center">Sisa Stok</th>
                            <th class="font-semibold uppercase tracking-wider py-4 text-center">Status</th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-gray-200 dark:divide-gray-700 text-gray-700 dark:text-gray-300">
                        
                        @forelse($products as $p)

                            @php
                                $stock = $p->total_in - $p->total_out;
                            @endphp

                            <tr class="hover:bg-gray-50 dark:hover:bg-gray-700/50 transition-colors group">
                                
                                <td class="py-4 font-mono text-sm text-gray-500 dark:text-gray-400">
                                    {{ $p->code }}
                                </td>

                                <td class="py-4 font-medium text-gray-900 dark:text-white">
                                    {{ $p->name }}
                                </td>

                                <td class="py-4 text-center text-green-600 dark:text-green-400 font-medium">
                                    {{ $p->total_in }}
                                </td>

                                <td class="py-4 text-center text-red-600 dark:text-red-400 font-medium">
                                    {{ $p->total_out }}
                                </td>

                                <td class="py-4 text-center">
                                    <span class="text-lg font-bold text-gray-900 dark:text-white">
                                        {{ $stock }}
                                    </span>
                                </td>

                                <td class="py-4 text-center">
                                    @if($stock <= $p->minimum_stock)
                                        <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-bold bg-red-100 text-red-800 dark:bg-red-900/30 dark:text-red-400 border border-red-200 dark:border-red-800">
                                            <span class="w-1.5 h-1.5 rounded-full bg-red-600 animate-pulse"></span>
                                            Stok Kritis
                                        </span>
                                    @else
                                        <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-bold bg-green-100 text-green-800 dark:bg-green-900/30 dark:text-green-400 border border-green-200 dark:border-green-800">
                                            <span class="w-1.5 h-1.5 rounded-full bg-green-500"></span>
                                            Aman
                                        </span>
                                    @endif
                                </td>

                            </tr>

                        @empty
                            <tr>
                                <td colspan="6" class="py-12 text-center">
                                    <div class="flex flex-col items-center justify-center text-gray-400 dark:text-gray-500">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-12 w-12 mb-4 opacity-50" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4" />
                                        </svg>
                                        <span class="text-base font-medium">Belum ada data barang</span>
                                        <p class="text-sm mt-1">Data stok akan muncul setelah Anda menambahkan barang ke master data.</p>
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