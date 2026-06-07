<x-kasir-layout>
    <div class="max-w-6xl mx-auto px-4 py-6 md:mb-20">
        <div class="mb-6 flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <p class="mt-1 text-gray-500">Periode {{ $date->format('d M Y') }}</p>
            </div>
            <form method="GET" class="flex gap-2">
                <input type="date" name="date" value="{{ $date->format('Y-m-d') }}" class="rounded-md border-gray-300 px-3 py-2 text-sm focus:border-orange-500 focus:ring-orange-500">
                <button class="rounded-md bg-orange-500 px-4 py-2 text-sm font-semibold text-white hover:bg-orange-600">Filter</button>
                <a href="{{ route('finance.index', ['date' => $date->format('Y-m-d')]) }}" class="rounded-md border border-orange-200 bg-white px-4 py-2 text-sm font-semibold text-orange-600 hover:bg-orange-50">Kembali</a>
            </form>
        </div>

        <div class="grid gap-4 md:grid-cols-3">
            @foreach ([
                ['Kas Awal', $openingBalance],
                ['Uang Sistem', $expectedCash],
                ['Uang Aktual', $actualCash],
            ] as [$label, $value])
                <div class="rounded-md bg-white p-5 shadow-sm">
                    <p class="text-sm text-gray-500">{{ $label }}</p>
                    <p class="mt-2 text-2xl font-bold text-gray-800">Rp {{ number_format($value, 0, ',', '.') }}</p>
                </div>
            @endforeach
        </div>

        <section class="mt-6 rounded-md bg-white p-5 shadow-sm">
            <h2 class="text-lg font-semibold text-gray-800">Komponen Kas</h2>
            <div class="mt-4 space-y-3 text-sm">
                <div class="flex justify-between"><span>Kas Awal Shift</span><span>Rp {{ number_format($openingBalance, 0, ',', '.') }}</span></div>
                <div class="flex justify-between"><span>Penjualan Cash</span><span>Rp {{ number_format($cashSales, 0, ',', '.') }}</span></div>
                <div class="flex justify-between"><span>Penjualan Non Cash</span><span>Rp {{ number_format($nonCashSales, 0, ',', '.') }}</span></div>
                <div class="flex justify-between"><span>Kas Masuk</span><span>Rp {{ number_format($cashIn, 0, ',', '.') }}</span></div>
                <div class="flex justify-between"><span>Kas Keluar</span><span>Rp {{ number_format($cashOut, 0, ',', '.') }}</span></div>
                <div class="flex justify-between border-t pt-3 font-bold"><span>Selisih Aktual vs Sistem</span><span>Rp {{ number_format($difference, 0, ',', '.') }}</span></div>
            </div>
        </section>

        <section class="mt-6 overflow-hidden rounded-md bg-white shadow-sm">
            <div class="border-b p-5">
                <h2 class="text-lg font-semibold text-gray-800">Shift Kasir</h2>
            </div>
            <div class="divide-y">
                @forelse($shifts as $shift)
                    <a href="{{ route('kasir.shift.receipt', $shift) }}" class="block p-4 hover:bg-orange-50">
                        <div class="flex justify-between gap-4">
                            <div>
                                <p class="font-semibold text-gray-800">{{ $shift->user?->name }}</p>
                                <p class="text-sm text-gray-500">{{ $shift->opened_at->format('d M Y H:i') }} - {{ $shift->closed_at?->format('H:i') ?? 'Berjalan' }}</p>
                            </div>
                            <p class="text-right text-sm">
                                <span class="block font-semibold">Rp {{ number_format($shift->opening_balance, 0, ',', '.') }}</span>
                                <span class="text-gray-500">kas awal</span>
                            </p>
                        </div>
                    </a>
                @empty
                    <div class="p-8 text-center text-gray-500">Tidak ada shift pada tanggal ini.</div>
                @endforelse
            </div>
        </section>
    </div>
</x-kasir-layout>
