<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Sistem Inventory') }}</title>

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="font-sans antialiased bg-gray-50 dark:bg-gray-900 text-gray-800 dark:text-gray-200">

    <div class="drawer lg:drawer-open">

        <input id="my-drawer-3" type="checkbox" class="drawer-toggle" />

        <div class="drawer-content flex flex-col min-h-screen">

            <header class="sticky top-0 z-30 flex items-center justify-between px-6 py-3 bg-white/80 dark:bg-gray-800/80 backdrop-blur-md border-b border-gray-200 dark:border-gray-700 shadow-sm w-full">

                <div class="flex items-center gap-4">
                    <label for="my-drawer-3" class="btn btn-square btn-ghost lg:hidden">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" class="inline-block w-6 h-6 stroke-current">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path>
                        </svg>
                    </label>

                    <h1 class="text-xl font-bold text-gray-700 dark:text-white hidden sm:block">
                        Dashboard System
                    </h1>
                </div>

                <div class="flex items-center gap-3">
                    <div class="text-right hidden sm:block">
                        <div class="text-sm font-bold">{{ Auth::user()->name ?? 'Adam' }}</div>
                        <div class="text-xs text-gray-500 dark:text-gray-400">Administrator</div>
                    </div>
                    <div class="avatar placeholder">
                        <div class="bg-blue-600 text-white rounded-full w-10 h-10 flex items-center justify-center font-bold">
                            <span>{{ substr(Auth::user()->name ?? 'A', 0, 1) }}</span>
                        </div>
                    </div>
                </div>

            </header>

            <main class="flex-1 p-6">
                <div class="max-w-7xl mx-auto">
                    {{ $slot }}
                </div>
            </main>

        </div>

        <div class="drawer-side z-40">
            <label for="my-drawer-3" aria-label="close sidebar" class="drawer-overlay"></label>

            <aside class="w-72 min-h-screen bg-white dark:bg-gray-800 border-r border-gray-200 dark:border-gray-700">
                <ul class="menu p-4 h-full">
                    
                    @include('layouts.sidebar')

                </ul>
            </aside>
        </div>

    </div>

</body>

</html>