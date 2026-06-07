<x-kasir-layout>
    <div class="max-w-6xl mx-auto px-4 py-6 md:mb-20">
        <div class="mb-6 flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <p class="mt-1 text-gray-500">Rincian kas masuk dan keluar {{ $date->format('d M Y') }}</p>
            </div>
            <form method="GET" class="flex gap-2">
                <input type="date" name="date" value="{{ $date->format('Y-m-d') }}" class="rounded-md border-gray-300 px-3 py-2 text-sm focus:border-orange-500 focus:ring-orange-500">
                <button class="rounded-md bg-orange-500 px-4 py-2 text-sm font-semibold text-white hover:bg-orange-600">Filter</button>
                <a href="{{ route('finance.index', ['date' => $date->format('Y-m-d')]) }}" class="rounded-md border border-orange-200 bg-white px-4 py-2 text-sm font-semibold text-orange-600 hover:bg-orange-50">Kembali</a>
            </form>
        </div>

        <div class="grid gap-4 md:grid-cols-3">
            <div class="rounded-md bg-white p-5 shadow-sm">
                <p class="text-sm text-gray-500">Kas Masuk</p>
                <p class="mt-2 text-2xl font-bold text-green-600">Rp {{ number_format($cashIn, 0, ',', '.') }}</p>
            </div>
            <div class="rounded-md bg-white p-5 shadow-sm">
                <p class="text-sm text-gray-500">Kas Keluar</p>
                <p class="mt-2 text-2xl font-bold text-red-600">Rp {{ number_format($cashOut, 0, ',', '.') }}</p>
            </div>
            <div class="rounded-md bg-white p-5 shadow-sm">
                <p class="text-sm text-gray-500">Saldo Mutasi</p>
                <p class="mt-2 text-2xl font-bold text-gray-800">Rp {{ number_format($cashIn - $cashOut, 0, ',', '.') }}</p>
            </div>
        </div>

        <section class="mt-6 overflow-hidden rounded-md bg-white shadow-sm">
            <div class="border-b p-5">
                <h2 class="text-lg font-semibold text-gray-800">Rincian Mutasi</h2>
            </div>
            <div class="divide-y">
                @forelse($movements as $movement)
                    <div class="p-4">
                        <div class="flex flex-col gap-3 sm:flex-row sm:items-start sm:justify-between">
                            <div>
                                <p class="font-semibold text-gray-800">{{ $movement->name }}</p>
                                <p class="text-sm text-gray-500">{{ $movement->occurred_at->format('d M Y H:i') }} oleh {{ $movement->user?->name }}</p>
                                <p class="text-sm text-gray-500">Shift: {{ $movement->cashShift?->user?->name ?? '-' }}</p>
                                @if($movement->note)
                                    <p class="mt-2 text-sm text-gray-600">{{ $movement->note }}</p>
                                @endif
                            </div>
                            <p class="font-bold {{ $movement->type === 'in' ? 'text-green-600' : 'text-red-600' }}">
                                {{ $movement->type === 'in' ? '+' : '-' }} Rp {{ number_format($movement->amount, 0, ',', '.') }}
                            </p>
                        </div>
                    </div>
                @empty
                    <div class="p-8 text-center text-gray-500">Belum ada mutasi pada tanggal ini.</div>
                @endforelse
            </div>
        </section>

        <div class="mt-6">
            {{ $movements->links() }}
        </div>
    </div>
</x-kasir-layout>
