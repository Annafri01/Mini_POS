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

        <div class="grid gap-4 md:grid-cols-4">
            @foreach ([
                ['Pendapatan', $revenue, 'text-orange-600'],
                ['HPP', $costOfGoods, 'text-red-600'],
                ['Laba Kotor', $grossProfit, 'text-green-600'],
                ['Laba Bersih', $netProfit, 'text-gray-800'],
            ] as [$label, $value, $class])
                <div class="rounded-md bg-white p-5 shadow-sm">
                    <p class="text-sm text-gray-500">{{ $label }}</p>
                    <p class="mt-2 text-2xl font-bold {{ $class }}">Rp {{ number_format($value, 0, ',', '.') }}</p>
                </div>
            @endforeach
        </div>

        <section class="mt-6 rounded-md bg-white p-5 shadow-sm">
            <h2 class="text-lg font-semibold text-gray-800">Rincian</h2>
            <div class="mt-4 space-y-3 text-sm">
                <div class="flex justify-between"><span>Penjualan Bersih</span><span>Rp {{ number_format($revenue, 0, ',', '.') }}</span></div>
                <div class="flex justify-between"><span>Harga Pokok Penjualan</span><span>Rp {{ number_format($costOfGoods, 0, ',', '.') }}</span></div>
                <div class="flex justify-between border-t pt-3 font-semibold"><span>Laba Kotor</span><span>Rp {{ number_format($grossProfit, 0, ',', '.') }}</span></div>
                <div class="flex justify-between"><span>Kas Masuk Manual</span><span>Rp {{ number_format($cashIn, 0, ',', '.') }}</span></div>
                <div class="flex justify-between"><span>Kas Keluar Manual</span><span>Rp {{ number_format($cashOut, 0, ',', '.') }}</span></div>
                <div class="flex justify-between border-t pt-3 text-lg font-bold"><span>Laba Bersih Estimasi</span><span>Rp {{ number_format($netProfit, 0, ',', '.') }}</span></div>
            </div>
        </section>

        <section class="mt-6 overflow-hidden rounded-md bg-white shadow-sm">
            <div class="border-b p-5">
                <h2 class="text-lg font-semibold text-gray-800">Transaksi Penjualan</h2>
            </div>
            <div class="divide-y">
                @forelse($invoices as $invoice)
                    <a href="{{ route('kasir.invoice', $invoice) }}" class="flex justify-between gap-4 p-4 hover:bg-orange-50">
                        <div>
                            <p class="font-mono text-sm text-gray-500">{{ $invoice->no_invoice }}</p>
                            <p class="text-sm text-gray-500">{{ $invoice->transaction_date->format('d M Y H:i') }}</p>
                        </div>
                        <p class="font-bold text-gray-800">Rp {{ number_format($invoice->total, 0, ',', '.') }}</p>
                    </a>
                @empty
                    <div class="p-8 text-center text-gray-500">Belum ada transaksi pada tanggal ini.</div>
                @endforelse
            </div>
        </section>
    </div>
</x-kasir-layout>
