<x-kasir-layout>

    <div class="max-w-7xl mx-auto px-4 py-6">

        {{-- Header Page --}}
        <div class="flex flex-col sm:flex-row sm:items-center justify-between mb-8 gap-4">
            {{-- <div>
                <p class="text-gray-500 mt-1">Daftar semua transaksi yang telah dilakukan</p>
            </div> --}}
            
            <form method="GET" action="{{ route('kasir.riwayat') }}" class="grid grid-cols-4 md:grid-cols-5 w-full gap-2">
                <input type="date" name="date" value="{{ $filterDate?->format('Y-m-d') }}"
                       class="col-span-2 md:col-span-1 w-full rounded-md border-gray-300 px-3 py-2 text-sm focus:border-orange-500 focus:ring-orange-500">
                       <a href="{{ route('kasir.riwayat', ['date' => now()->format('Y-m-d')]) }}"
                           class="rounded-md border border-gray-300 bg-white px-4 py-2 text-sm font-semibold text-gray-700 hover:bg-gray-50">
                           Hari Ini
                        </a>
                        <button class="rounded-md bg-orange-500 px-4 py-2 text-sm font-semibold text-white hover:bg-orange-600">
                            Filter
                        </button>
                <a href="{{ route('kasir.riwayat') }}"
                   class="col-span-2 md:col-span-1 text-center rounded-md border border-orange-200 bg-white px-4 py-2 text-sm font-semibold text-orange-600 hover:bg-orange-50">
                    Shift Aktif
                </a>
                <a href="#"
                   class="disabled col-span-2 md:col-span-1 text-center rounded-md border border-orange-200 bg-white px-4 py-2 text-sm font-semibold text-gray-700">
                    {{ Auth::user()->name }}
                </a>
            </form>
        </div>

        <div class="mb-6 grid gap-4 md:grid-cols-4">
            <div class="rounded-md bg-white p-5 shadow-sm">
                <p class="text-sm text-gray-500">Kas Buka</p>
                <p class="mt-2 text-2xl font-bold text-gray-800">Rp {{ number_format($openShift?->opening_balance ?? 0, 0, ',', '.') }}</p>
            </div>
            <div class="rounded-md bg-white p-5 shadow-sm">
                <p class="text-sm text-gray-500">Kas Masuk Shift</p>
                <p class="mt-2 text-2xl font-bold text-green-600">Rp {{ number_format($shiftCashIn, 0, ',', '.') }}</p>
            </div>
            <div class="rounded-md bg-white p-5 shadow-sm">
                <p class="text-sm text-gray-500">Kas Keluar Shift</p>
                <p class="mt-2 text-2xl font-bold text-red-600">Rp {{ number_format($shiftCashOut, 0, ',', '.') }}</p>
            </div>
            <div class="rounded-md bg-white p-5 shadow-sm">
                <p class="text-sm text-gray-500">Total</p>
                <p class="mt-2 text-2xl font-bold text-orange-600">Rp {{ number_format($filteredTotal, 0, ',', '.') }}</p>
            </div>
        </div>

        {{-- Card Riwayat --}}
        <div class="space-y-4" id="riwayat-list">
            @forelse($riwayat as $invoice)
            <div class="bg-white rounded-md shadow-sm overflow-hidden border border-gray-100 hover:border-orange-200 transition-all">
                <div class="p-5">
                    <div class="flex justify-between items-start">
                        <div>
                            <p class="font-mono text-sm text-gray-500">{{ $invoice->no_invoice }}</p>
                            <p class="text-lg font-semibold text-gray-800 mt-1">
                                Rp {{ number_format($invoice->total) }}
                            </p>
                        </div>
                        <div class="text-right">
                            <span class="inline-block px-4 py-1.5 text-xs font-medium rounded-md 
                                {{ $invoice->payment_method === 'cash' ? 'bg-green-100 text-green-700' : 'bg-blue-100 text-blue-700' }}">
                                {{ ucfirst($invoice->payment_method) }}
                            </span>
                            <p class="text-xs text-gray-500 mt-2">
                                {{ $invoice->transaction_date->format('d M Y • H:i') }}
                            </p>
                        </div>
                    </div>

                    {{-- Info Pelanggan --}}
                    <div class="mt-4 pt-4 border-t border-gray-100 flex items-center justify-between">
                        <div class="flex items-center gap-3">
                            @if($invoice->clientData)
                                <div class="w-8 h-8 bg-orange-100 rounded-md flex items-center justify-center text-orange-600">
                                    👤
                                </div>
                                <div>
                                    <p class="font-medium text-sm">{{ $invoice->clientData->name }}</p>
                                    @if($invoice->clientData->phone)
                                        <p class="text-xs text-gray-500">{{ $invoice->clientData->phone }}</p>
                                    @endif
                                </div>
                            @else
                                <div class="text-gray-400 text-sm">Pelanggan Umum</div>
                            @endif
                        </div>

                        <a href="{{ route('kasir.invoice', $invoice) }}" class="px-5 py-2 text-sm font-medium text-orange-600 hover:text-orange-700 transition">Lihat Detail</a>
                    </div>
                </div>
            </div>
            @empty
            <div class="bg-white rounded-md p-12 text-center">
                <div class="text-6xl mb-4">📭</div>
                <p class="text-gray-500 text-lg">Belum ada riwayat penjualan</p>
            </div>
            @endforelse
        </div>

        {{-- Pagination --}}
        <div class="mt-10 flex justify-center">
            {{ $riwayat->links() }}
        </div>
    </div>
</x-kasir-layout>
