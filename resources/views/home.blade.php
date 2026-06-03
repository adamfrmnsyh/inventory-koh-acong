<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Test Tailwind</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-100">

    <div class="min-h-screen flex flex-col items-center justify-center gap-6">

        <h1 class="text-6xl font-bold text-red-500">
            TAILWIND BERHASIL 🎉
        </h1>

        <div class="bg-blue-500 text-white px-8 py-4 rounded-xl shadow-xl">
            Kotak Biru
        </div>

        <button class="bg-green-500 hover:bg-green-700 text-white font-bold py-3 px-6 rounded-lg">
            Tombol Test
        </button>

    </div>

</body>
</html>