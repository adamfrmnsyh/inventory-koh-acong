<x-app-layout>

    <div class="max-w-7xl mx-auto py-8 px-4 sm:px-6 lg:px-8">

        <div class="mb-8">
            <h2 class="text-2xl font-bold text-gray-800 dark:text-white">
                Dashboard Overview
            </h2>
            <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">
                Ringkasan data inventaris dan pergerakan stok barang saat ini.
            </p>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">

            <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700 p-6 flex items-center justify-between hover:shadow-md transition-shadow">
                <div>
                    <h3 class="text-sm font-medium text-gray-500 dark:text-gray-400">Total Barang</h3>
                    <p class="text-3xl font-bold text-gray-900 dark:text-white mt-1">{{ $totalBarang }}</p>
                </div>
                <div class="p-3 bg-blue-100 text-blue-600 dark:bg-blue-900/30 dark:text-blue-400 rounded-lg">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
                    </svg>
                </div>
            </div>

            <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700 p-6 flex items-center justify-between hover:shadow-md transition-shadow">
                <div>
                    <h3 class="text-sm font-medium text-gray-500 dark:text-gray-400">Stok Masuk</h3>
                    <p class="text-3xl font-bold text-gray-900 dark:text-white mt-1">{{ $totalStockIn }}</p>
                </div>
                <div class="p-3 bg-green-100 text-green-600 dark:bg-green-900/30 dark:text-green-400 rounded-lg">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z" />
                    </svg>
                </div>
            </div>

            <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700 p-6 flex items-center justify-between hover:shadow-md transition-shadow">
                <div>
                    <h3 class="text-sm font-medium text-gray-500 dark:text-gray-400">Stok Keluar</h3>
                    <p class="text-3xl font-bold text-gray-900 dark:text-white mt-1">{{ $totalStockOut }}</p>
                </div>
                <div class="p-3 bg-orange-100 text-orange-600 dark:bg-orange-900/30 dark:text-orange-400 rounded-lg">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z" />
                    </svg>
                </div>
            </div>

            <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700 p-6 flex items-center justify-between hover:shadow-md transition-shadow">
                <div>
                    <h3 class="text-sm font-medium text-gray-500 dark:text-gray-400">Peringatan Stok</h3>
                    <p class="text-3xl font-bold text-red-600 dark:text-red-400 mt-1">{{ $stokRendah }}</p>
                </div>
                <div class="p-3 bg-red-100 text-red-600 dark:bg-red-900/30 dark:text-red-400 rounded-lg">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                    </svg>
                </div>
            </div>

        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

            <div class="lg:col-span-2 bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700 p-6">
                <h3 class="text-lg font-bold text-gray-800 dark:text-white mb-4">Statistik Barang Masuk vs Keluar</h3>
                <div class="relative h-72 w-full">
                    <canvas id="inventoryChart"></canvas>
                </div>
            </div>

            <div class="bg-gradient-to-br from-blue-600 to-indigo-700 rounded-xl shadow-md p-6 text-white flex flex-col justify-between">
                <div>
                    <div class="flex items-center gap-3 mb-4">
                        <div class="p-2 bg-white/20 rounded-lg">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 3v4M3 5h4M6 17v4m-2-2h4m5-16l2.286 6.857L21 12l-5.714 2.143L13 21l-2.286-6.857L5 12l5.714-2.143L13 3z" />
                            </svg>
                        </div>
                        <h3 class="text-lg font-bold">Barang Stok Terbanyak</h3>
                    </div>
                    
                    @if($stokTertinggi)
                        <h4 class="text-2xl font-extrabold mt-4 truncate">{{ $stokTertinggi->name }}</h4>
                        <p class="text-blue-100 mt-1">Stok Tersedia Saat Ini:</p>
                    @else
                        <h4 class="text-xl font-bold mt-4">Belum ada data</h4>
                    @endif
                </div>

                @if($stokTertinggi)
                    <div class="mt-6">
                        <span class="text-5xl font-black">{{ $stokTertinggi->stock }}</span>
                        <span class="text-lg ml-1 font-medium text-blue-200">Unit</span>
                    </div>
                @endif
            </div>

        </div>

    </div>

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const ctx = document.getElementById('inventoryChart').getContext('2d');
            
            // Konfigurasi Chart
            new Chart(ctx, {
                type: 'bar',
                data: {
                    // Label bulan diubah menjadi 12 bulan penuh
                    labels: ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agt', 'Sep', 'Okt', 'Nov', 'Des'],
                    datasets: [
                        {
                            label: 'Barang Masuk',
                            // Mengambil data dinamis dari Controller
                            data: @json($chartDataMasuk), 
                            backgroundColor: 'rgba(34, 197, 94, 0.7)', // Warna Hijau
                            borderColor: 'rgba(34, 197, 94, 1)',
                            borderWidth: 1,
                            borderRadius: 4
                        },
                        {
                            label: 'Barang Keluar',
                            // Mengambil data dinamis dari Controller
                            data: @json($chartDataKeluar), 
                            backgroundColor: 'rgba(239, 68, 68, 0.7)', // Warna Merah
                            borderColor: 'rgba(239, 68, 68, 1)',
                            borderWidth: 1,
                            borderRadius: 4
                        }
                    ]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            position: 'bottom',
                            labels: {
                                color: '#6b7280' // Warna text legend
                            }
                        }
                    },
                    scales: {
                        y: {
                            beginAtZero: true,
                            grid: {
                                color: '#f3f4f6' // Warna garis background chart
                            },
                            ticks: {
                                color: '#6b7280'
                            }
                        },
                        x: {
                            grid: {
                                display: false
                            },
                            ticks: {
                                color: '#6b7280'
                            }
                        }
                    }
                }
            });
        });
    </script>

</x-app-layout>