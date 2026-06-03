<div class="flex items-center justify-center py-6 border-b border-gray-200 dark:border-gray-700 mb-4">
    <h1 class="text-xl font-bold text-blue-600 dark:text-blue-400 flex items-center gap-2">
        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
            <path stroke-linecap="round" stroke-linejoin="round" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
        </svg>
        Inventory System
    </h1>
</div>

<div class="flex flex-col gap-1 w-full font-medium text-gray-600 dark:text-gray-300">

    <li>
        <a href="/dashboard" class="flex items-center gap-3 px-4 py-3 hover:bg-blue-50 hover:text-blue-600 dark:hover:bg-gray-700 dark:hover:text-blue-400 rounded-lg transition-colors">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />
            </svg>
            Dashboard
        </a>
    </li>

    <li>
        <details class="group">
            <summary class="flex items-center gap-3 px-4 py-3 hover:bg-blue-50 hover:text-blue-600 dark:hover:bg-gray-700 dark:hover:text-blue-400 rounded-lg cursor-pointer transition-colors">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M8 7v8a2 2 0 002 2h6M8 7V5a2 2 0 012-2h4.586a1 1 0 01.707.293l4.414 4.414a1 1 0 01.293.707V15a2 2 0 01-2 2h-2M8 7H6a2 2 0 00-2 2v10a2 2 0 002 2h8a2 2 0 002-2v-2" />
                </svg>
                Persediaan Barang
            </summary>

            <ul class="mt-2 ml-4 pl-4 border-l-2 border-gray-200 dark:border-gray-600 space-y-1">
                <li>
                    <a href="/stock-ins" class="block px-4 py-2 text-sm hover:text-blue-600 dark:hover:text-blue-400 rounded-md transition-colors">Barang Masuk</a>
                </li>
                <li>
                    <a href="/stock-outs" class="block px-4 py-2 text-sm hover:text-blue-600 dark:hover:text-blue-400 rounded-md transition-colors">Barang Keluar</a>
                </li>
                <li>
                    <a href="/stocks" class="block px-4 py-2 text-sm hover:text-blue-600 dark:hover:text-blue-400 rounded-md transition-colors">Stock Saat Ini</a>
                </li>
            </ul>
        </details>
    </li>

    @if(auth()->user()->role === 'admin')
    <li>
        <details class="group">
            <summary class="flex items-center gap-3 px-4 py-3 hover:bg-blue-50 hover:text-blue-600 dark:hover:bg-gray-700 dark:hover:text-blue-400 rounded-lg cursor-pointer transition-colors">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M4 7v10c0 2.21 3.582 4 8 4s8-1.79 8-4V7M4 7c0 2.21 3.582 4 8 4s8-1.79 8-4M4 7c0-2.21 3.582-4 8-4s8 1.79 8 4m0 5c0 2.21-3.582 4-8 4s-8-1.79-8-4" />
                </svg>
                Master Data
            </summary>
            
            <ul class="mt-2 ml-4 pl-4 border-l-2 border-gray-200 dark:border-gray-600 space-y-1">
                <li><a href="/categories" class="block px-4 py-2 text-sm hover:text-blue-600 dark:hover:text-blue-400 rounded-md transition-colors">Kategori Barang</a></li>
                <li><a href="/products" class="block px-4 py-2 text-sm hover:text-blue-600 dark:hover:text-blue-400 rounded-md transition-colors">Daftar Barang</a></li>
            </ul>
        </details>
    </li>
    @endif
    <li>
        <a href="/reports" class="flex items-center gap-3 px-4 py-3 hover:bg-blue-50 hover:text-blue-600 dark:hover:bg-gray-700 dark:hover:text-blue-400 rounded-lg transition-colors">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
            </svg>
            Laporan
        </a>
    </li>

    <li class="my-4 border-t border-gray-200 dark:border-gray-700"></li>

    <li>
        <form method="POST" action="/logout" class="w-full m-0 p-0">
            @csrf
            <button type="submit" class="flex w-full items-center gap-3 px-4 py-3 text-red-500 hover:bg-red-50 hover:text-red-600 dark:hover:bg-red-900/30 rounded-lg transition-colors">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                </svg>
                Logout
            </button>
        </form>
    </li>

</div>