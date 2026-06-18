<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'POS UMKM') }} </title>

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-sans antialiased bg-orange-50">
    @php
        $isAdmin = auth()->user()->role === 'admin';
        $pageTitle = match (true) {
            request()->routeIs('kasir.index') => 'Mini POS',
            request()->routeIs('kasir.pembayaran') => 'Pembayaran',
            request()->routeIs('kasir.riwayat') => 'Riwayat Penjualan',
            request()->routeIs('kasir.pengaturan') => 'Pengaturan',
            request()->routeIs('kasir.cash-movement.*') => 'Uang Masuk / Keluar',
            request()->routeIs('kasir.shift.close.*') => 'Tutup Kasir',
            request()->routeIs('kasir.invoice') => 'Bukti Pembayaran',
            request()->routeIs('kasir.shift.receipt') => 'Laporan Shift',
            request()->routeIs('finance.index') => 'Dashboard Keuangan',
            request()->routeIs('finance.profit-loss') => 'Laba Rugi Rinci',
            request()->routeIs('finance.cash-balance') => 'Neraca Kas Rinci',
            request()->routeIs('finance.ledger') => 'Buku Besar Kas',
            request()->routeIs('stok.*') => 'Manajemen Stok',
            request()->routeIs('kategori.*') => 'Manajemen Kategori',
            request()->routeIs('member.*') => 'Data Pelanggan',
            request()->routeIs('pengguna.*') => 'Data Pengguna & Roles',
            request()->routeIs('pos-config.*') => 'Konfigurasi POS',
            default => config('app.name'),
        };
    @endphp

    <div class="min-h-screen flex flex-col">
        {{-- HEADER UTAMA KASIR --}}
        <header class="bg-white border-b border-orange-100 shadow-sm sticky top-0 z-50">
            <div class="max-w-7xl mx-auto px-4 py-4 flex items-center justify-between">
                <div class="flex items-center gap-3">
                    {{-- section logo --}}
                    <div class="w-10 h-10 bg-orange-500 rounded-md flex items-center justify-center text-white font-bold text-2xl shadow">
                        <span class="icon-[streamline-freehand--shop-cashier]"></span>
                    </div>
                    <div>
                        <div class="text-xl font-bold text-gray-900 tracking-tight">{{ $pageTitle }}</div>
                        <p class="text-xs text-gray-500 -mt-1">Sistem Kasir UMKM</p>
                    </div>
                </div>

                <div class="flex items-center gap-4">
                    <div class="text-right block">
                        <p class="font-semibold text-gray-800">{{ auth()->user()->name }}</p>
                        <p class="text-xs text-orange-600 capitalize">
                            {{ auth()->user()->role == 'admin' ? 'admin' : 'staff' }}
                        </p>
                    </div>
                    <div class="w-10 h-10 bg-orange-600 text-white rounded-md flex items-center justify-center font-bold text-xl shadow">
                        {{-- {{ strtoupper(substr(auth()->user()->name, 0, 1)) }} --}}
                       {{ auth()->user()->role == 'admin' ? 'A' : 'K' }}
                    </div>
                </div>
            </div>
        </header>

        {{-- MAIN CONTENT --}}
        <main class="flex-1 pb-20 md:pb-6">
            {{ $slot }}
        </main>

    </div>

    {{-- BOTTOM NAVIGATION (HP & Tablet) --}}
    <nav class="fixed bottom-0 left-0 right-0 bg-white border-t border-gray-200 z-50">
        <div class="max-w-7xl mx-auto grid {{ $isAdmin ? 'grid-cols-4' : 'grid-cols-3' }} py-2">
            <a href="{{ route('kasir.index') }}" class="flex flex-col items-center {{ request()->routeIs('kasir.index') ? 'text-orange-500' : 'text-gray-500 hover:text-gray-700' }}">
                <span class="text-3xl icon-[hugeicons--cashier-02]"></span>
                <span class="text-xs mt-1 font-medium">Kasir</span>
            </a>
            @if($isAdmin)
                <a href="{{ route('finance.index') }}" class="flex flex-col items-center {{ request()->routeIs('finance.*') ? 'text-orange-500' : 'text-gray-500 hover:text-gray-700' }} text-gray-500 hover:text-gray-700">
                    <span class="text-3xl icon-[solar--chart-2-bold]"></span>
                    <span class="text-xs mt-1">Pendapatan</span>
                </a>
            @endif
            <a href="{{ route('kasir.riwayat') }}" class="flex flex-col items-center {{ request()->routeIs('kasir.riwayat') ? 'text-orange-500' : 'text-gray-500 hover:text-gray-700' }} text-gray-500 hover:text-gray-700">
                <span class="text-3xl icon-[uil--transaction]"></span>
                <span class="text-xs mt-1">Riwayat</span>
            </a>
            <a href="{{ route('kasir.pengaturan') }}" class="flex flex-col items-center {{ request()->routeIs('kasir.pengaturan') ? 'text-orange-500' : 'text-gray-500 hover:text-gray-700' }} text-gray-500 hover:text-gray-700">
                <span class="text-3xl icon-[garden--gear-stroke-16]"></span>
                <span class="text-xs mt-1">Pengaturan</span>
            </a>
        </div>
    </nav>

</body>
</html>
