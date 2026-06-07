<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'POS UMKM') }} - Login Kasir</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

    <!-- Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-sans antialiased bg-orange-50">

    <div class="min-h-screen flex items-center justify-center px-4 py-8 sm:py-10 lg:py-12">
        <div class="w-full max-w-md">

            <!-- Logo + Title -->
            <div class="text-center mb-6 sm:mb-8 lg:mb-10 -mt-8 sm:-mt-6 lg:mt-0">
                <div class="mx-auto w-20 h-20 bg-orange-500 rounded-2xl flex items-center justify-center shadow-lg">
                    <span class="text-white text-4xl font-bold">POS</span>
                </div>
                <h1 class="mt-4 sm:mt-5 lg:mt-6 text-3xl font-semibold text-gray-800">
                    Selamat Datang Kembali
                </h1>
                <p class="mt-2 text-gray-600">
                    Masuk untuk mengelola kasir &amp; penjualan
                </p>
            </div>

            <!-- Card Login -->
            <div class="bg-white rounded-3xl shadow-xl overflow-hidden">
                <div class="p-8">
                    {{ $slot }}
                </div>
            </div>

            <!-- Footer -->
            <div class="text-center mt-8 text-sm text-gray-500">
                © {{ date('Y') }} Mini POS - Semua hak dilindungi
            </div>
        </div>
    </div>

</body>
</html>
