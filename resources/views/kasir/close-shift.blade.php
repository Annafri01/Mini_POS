<x-kasir-layout>
    <div class="max-w-3xl mx-auto px-4 py-8 md:mb-20">
        <p class="mt-1 text-gray-500 text-center font-bold">Hitung kas aktual dan bandingkan dengan sistem.</p>

        @if ($errors->any())
            <div class="mt-5 rounded-md border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">
                {{ $errors->first() }}
            </div>
        @endif

        <div class="mt-6 grid gap-4 sm:grid-cols-2">
            <div class="rounded-md bg-white p-5 shadow-sm">
                <p class="text-sm text-gray-500">Kas Awal</p>
                <p class="mt-2 text-2xl font-bold">Rp {{ number_format($shift->opening_balance, 0, ',', '.') }}</p>
            </div>
            <div class="rounded-md bg-white p-5 shadow-sm">
                <p class="text-sm text-gray-500">Uang Sistem</p>
                <p class="mt-2 text-2xl font-bold text-orange-600">Rp {{ number_format($summary['expected_cash'], 0, ',', '.') }}</p>
            </div>
            <div class="rounded-md bg-white p-5 shadow-sm">
                <p class="text-sm text-gray-500">Cash</p>
                <p class="mt-2 text-xl font-bold">Rp {{ number_format($summary['cash_sales'], 0, ',', '.') }}</p>
            </div>
            <div class="rounded-md bg-white p-5 shadow-sm">
                <p class="text-sm text-gray-500">QRIS / Non Cash</p>
                <p class="mt-2 text-xl font-bold">Rp {{ number_format($summary['non_cash_sales'], 0, ',', '.') }}</p>
            </div>
        </div>

        <form id="close-shift-form" method="POST" action="{{ route('kasir.shift.close') }}" class="mt-6 rounded-md bg-white p-5 shadow-sm">
            @csrf
            <label for="closing_balance" class="mb-1.5 block text-sm font-medium text-gray-700">Kas Aktual</label>
            <input id="closing_balance" name="closing_balance" type="text" inputmode="numeric" required data-money-input
                   class="w-full rounded-md border-gray-300 px-4 py-3 text-xl font-bold focus:border-orange-500 focus:ring-orange-500">

            <label for="note" class="mb-1.5 mt-4 block text-sm font-medium text-gray-700">Catatan</label>
            <textarea id="note" name="note" rows="3" class="w-full rounded-md border-gray-300 px-4 py-2.5 focus:border-orange-500 focus:ring-orange-500"></textarea>

            <button class="mt-5 w-full rounded-md bg-red-500 px-4 py-4 font-semibold text-white hover:bg-red-600">
                Tutup Kasir
            </button>
        </form>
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

document.getElementById('close-shift-form').addEventListener('submit', (event) => {
    const savedCart = localStorage.getItem('pos_cart');
    let cart = [];

    try {
        cart = savedCart ? JSON.parse(savedCart) : [];
    } catch (error) {
        cart = [];
    }

    if (Array.isArray(cart) && cart.length > 0) {
        event.preventDefault();
        Swal.fire('Keranjang Belum Kosong', 'Batalkan atau selesaikan transaksi sebelum tutup kasir.', 'warning');
        return;
    }

    document.querySelectorAll('[data-money-input]').forEach((input) => {
        input.value = onlyDigits(input.value);
    });
});
</script>
