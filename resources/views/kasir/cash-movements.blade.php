<x-kasir-layout>
    <div class="max-w-4xl mx-auto px-4 py-8 md:mb-20">
        <div class="mb-6 flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <p class="mt-1 text-gray-500 text-center font-bold">Catat mutasi kas untuk shift berjalan.</p>
            </div>
            {{-- <a href="{{ route('kasir.pengaturan') }}" class="rounded-md border border-orange-200 bg-white px-4 py-2.5 text-sm font-semibold text-orange-600 hover:bg-orange-50">Pengaturan</a> --}}
        </div>

        @if (session('status'))
            <div class="mb-5 rounded-md border border-green-200 bg-green-50 px-4 py-3 text-sm font-medium text-green-700">
                {{ session('status') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="mb-5 rounded-md border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">
                {{ $errors->first() }}
            </div>
        @endif

        <section class="rounded-md bg-white p-5 shadow-sm">
            <h2 class="text-lg font-semibold text-gray-800">Catat Mutasi</h2>
            <form method="POST" action="{{ route('kasir.cash-movement.store') }}" class="money-form mt-4 grid gap-3 md:grid-cols-[1fr_120px_150px_auto]">
                @csrf
                <input name="name" class="rounded-md border-gray-300 px-4 py-2.5 focus:border-orange-500 focus:ring-orange-500" placeholder="Nama transaksi" required>
                <select name="type" class="rounded-md border-gray-300 px-4 py-2.5 focus:border-orange-500 focus:ring-orange-500">
                    <option value="in">Masuk</option>
                    <option value="out">Keluar</option>
                </select>
                <input name="amount" type="text" inputmode="numeric" data-money-input class="rounded-md border-gray-300 px-4 py-2.5 focus:border-orange-500 focus:ring-orange-500" placeholder="Nominal" required>
                <button class="rounded-md bg-orange-500 px-4 py-2.5 font-semibold text-white hover:bg-orange-600">Catat</button>
            </form>
        </section>

        <section class="mt-6 overflow-hidden rounded-md bg-white shadow-sm">
            <div class="border-b p-5">
                <h2 class="text-lg font-semibold text-gray-800">Riwayat Mutasi Shift Ini</h2>
            </div>
            <div class="divide-y">
                @forelse($movements as $movement)
                    <div class="flex justify-between gap-4 p-4">
                        <div>
                            <p class="font-semibold">{{ $movement->name }}</p>
                            <p class="text-sm text-gray-500">{{ $movement->occurred_at->format('d M Y H:i') }}</p>
                        </div>
                        <p class="font-bold {{ $movement->type === 'in' ? 'text-green-600' : 'text-red-600' }}">
                            {{ $movement->type === 'in' ? '+' : '-' }} Rp {{ number_format($movement->amount, 0, ',', '.') }}
                        </p>
                    </div>
                @empty
                    <div class="p-8 text-center text-gray-500">Belum ada mutasi kas.</div>
                @endforelse
            </div>
        </section>
    </div>
</x-kasir-layout>

<script>
function onlyDigits(value) {
    return String(value || '').replace(/\D/g, '');
}

function formatMoneyInput(input) {
    const digits = onlyDigits(input.value);
    input.value = digits ? Number(digits).toLocaleString('id-ID') : '';
}

document.querySelectorAll('[data-money-input]').forEach((input) => {
    input.addEventListener('input', () => formatMoneyInput(input));
});

document.querySelectorAll('.money-form').forEach((form) => {
    form.addEventListener('submit', () => {
        form.querySelectorAll('[data-money-input]').forEach((input) => {
            input.value = onlyDigits(input.value);
        });
    });
});
</script>
