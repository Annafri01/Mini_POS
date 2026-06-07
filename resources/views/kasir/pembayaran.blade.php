<x-kasir-layout>
    <div class="max-w-lg mx-auto px-4 py-8">
        @if (empty($cart))
            <script>window.location.href = "{{ route('kasir.index') }}";</script>
        @endif

        @if ($errors->any())
            <div class="mb-5 rounded-md border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">
                <p class="font-semibold">Transaksi belum bisa disimpan.</p>
                <ul class="mt-2 list-disc space-y-1 pl-5">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @php
            $defaultPaymentMethod = $paymentMethods->firstWhere('is_cash', true) ?? $paymentMethods->first();
        @endphp

        <form id="payment-form" action="{{ route('kasir.store') }}" method="POST">
            @csrf
            <input type="hidden" name="payment_method" id="payment_method" value="{{ $defaultPaymentMethod?->code ?? 'cash' }}">
            <input type="hidden" name="points_used" id="points_used_hidden" value="0">

            <div class="bg-white rounded-2xl shadow-sm p-6 mb-6" x-data="customerSearch">
                <label class="block text-sm font-medium mb-3">Pilih Pelanggan</label>

                <input type="text" x-model="search"
                       @input="searchClients()"
                       class="w-full border border-gray-300 rounded-xl px-4 py-3"
                       placeholder="Cari nama atau nomor HP...">

                <div class="mt-2 max-h-60 overflow-auto border border-gray-200 rounded-xl"
                     :class="{ 'hidden': !showResults }">
                    <template x-for="client in filteredClients" :key="client.id">
                        <div @click="selectClient(client)"
                             class="px-4 py-3 hover:bg-orange-50 cursor-pointer border-b last:border-0">
                            <p class="font-medium" x-text="client.name"></p>
                            <p class="text-sm text-gray-500" x-text="client.phone"></p>
                        </div>
                    </template>
                </div>

                <input type="hidden" name="client_data_id" id="selected_client_id" value="">
            </div>

            <div class="bg-white rounded-2xl shadow-sm p-6 mb-6">
                <h2 class="font-semibold mb-4">Pembayaran</h2>
                @foreach ($cart as $item)
                    <div class="flex justify-between gap-4 py-2.5 border-b last:border-0 text-sm">
                        <div class="min-w-0">
                            <p class="font-medium leading-snug text-gray-800">{{ $item['name'] }}</p>
                            <p class="text-xs text-gray-500">x {{ $item['qty'] }}</p>
                        </div>
                        <p class="shrink-0 font-semibold text-gray-800">Rp {{ number_format($item['sell_price'] * $item['qty'], 0, ',', '.') }}</p>
                    </div>
                @endforeach

                <div class="mt-6 space-y-3 border-t pt-6">
                    <div class="flex justify-between text-sm text-gray-600">
                        <span>Subtotal</span>
                        <span>Rp {{ number_format($total, 0, ',', '.') }}</span>
                    </div>
                    <div id="point-deduction-row" class="hidden justify-between text-sm text-purple-600">
                        <span>Potongan Poin</span>
                        <span id="point-deduction-display">- Rp 0</span>
                    </div>
                    <div class="bg-orange-50 border border-orange-300 py-2 px-4 rounded-lg flex justify-between text-xl font-bold">
                        <span>Total Belanja</span>
                        <span class="text-orange-600" id="total-display">Rp {{ number_format($total, 0, ',', '.') }}</span>
                    </div>
                    <p id="point-earned-preview" class="text-xs text-green-600"></p>
                </div>
            </div>

            <div id="point-info" class="hidden bg-white rounded-2xl shadow-sm p-6 mb-6">
                <div class="flex items-center justify-between gap-4">
                    <div>
                        <p class="text-sm text-gray-500">Poin Pelanggan</p>
                        <p id="point-display" class="text-2xl font-bold text-purple-600">0 Poin</p>
                    </div>
                    <label class="flex items-center gap-3">
                        <input type="checkbox" id="use_point" class="w-5 h-5 accent-orange-500">
                        <span class="font-medium cursor-pointer">Gunakan Poin</span>
                    </label>
                </div>

                <div id="point-custom-box" class="hidden mt-5">
                    <label for="points_used_input" class="block text-sm font-medium text-gray-700 mb-2">
                        Jumlah poin dipakai <span class="text-gray-400">(1 poin = Rp {{ number_format($pointValue, 0, ',', '.') }})</span>
                    </label>
                    <input type="number" id="points_used_input" min="0" value="0"
                           class="w-full rounded-xl border border-gray-300 px-4 py-3 focus:border-orange-500 focus:ring-orange-500">
                    <p class="mt-2 text-xs text-gray-500" id="max-point-help">Maksimal 0 poin.</p>
                </div>
            </div>

            <div class="bg-white rounded-2xl shadow-sm p-6 mb-6">
                <p class="font-medium text-gray-700 mb-4">Metode Pembayaran</p>
                <div class="grid grid-cols-2 gap-3" id="payment-methods">
                    @foreach ($paymentMethods as $method)
                        <button type="button"
                                data-code="{{ $method->code }}"
                                data-is-cash="{{ $method->is_cash ? '1' : '0' }}"
                                onclick="selectPaymentMethod(this)"
                                class="payment-method-btn py-4 border-2 rounded-2xl font-semibold transition hover:border-orange-500 hover:bg-orange-50 {{ $method->is($defaultPaymentMethod) ? 'border-orange-500 text-orange-600 bg-orange-50' : 'border-gray-200 text-gray-700' }}">
                            {{ $method->name }}
                        </button>
                    @endforeach
                </div>
            </div>

            <div class="bg-white rounded-2xl shadow-sm p-6 mb-6">
                <label class="block text-sm font-medium mb-3">Uang yang Diterima</label>
                <div class="relative">
                    <span class="absolute left-6 top-1/2 -translate-y-1/2 text-3xl text-gray-400">Rp</span>
                    <input type="text" id="amount_received_display"
                           class="w-full text-4xl text-end font-bold border-2 border-orange-300 focus:border-orange-500 rounded-2xl py-6 pl-16 bg-gray-50"
                           value="0" disabled>
                    <input type="hidden" name="amount_received" id="amount_received_hidden" value="0">
                </div>
            </div>

            <div id="cash-quick-box" class="bg-white rounded-2xl shadow-sm p-6 mb-8">
                <p class="font-medium text-gray-700 mb-4">Pilih Nominal Cepat</p>

                <div class="grid grid-cols-3 gap-3 mb-6">
                    <button type="button" onclick="setExactAmount()"
                            class="py-5 border-2 border-orange-500 text-orange-600 font-semibold rounded-2xl hover:bg-orange-50">
                        Uang Pas
                    </button>
                    <button type="button" onclick="setRoundedAmount()"
                            class="py-5 border-2 border-orange-500 text-orange-600 font-semibold rounded-2xl hover:bg-orange-50">
                        Bulatkan
                    </button>
                    <button type="button" onclick="resetAmount()"
                            class="py-5 border-2 border-gray-300 text-gray-600 font-semibold rounded-2xl hover:bg-gray-50">
                        Reset
                    </button>
                </div>

                <div class="grid grid-cols-3 sm:grid-cols-4 gap-3">
                    @foreach ([100, 200, 500, 1000, 2000, 5000, 10000, 20000, 50000, 100000] as $amt)
                        <button type="button" onclick="addQuickAmount({{ $amt }})"
                                class="py-4 text-sm bg-white border-2 border-gray-200 hover:border-orange-500 hover:bg-orange-50 rounded-2xl font-semibold transition-all active:scale-95">
                            + Rp {{ number_format($amt, 0, ',', '.') }}
                        </button>
                    @endforeach
                </div>
            </div>

            <div class="bg-white rounded-2xl shadow-sm p-6 mb-8 text-center">
                <p class="text-sm text-gray-500">Kembalian</p>
                <p id="kembalian" class="text-4xl font-bold text-green-600">Rp 0</p>
            </div>

            <button type="submit" id="submit-btn"
                    class="w-full bg-orange-500 hover:bg-orange-600 text-white font-bold text-xl py-6 rounded-2xl transition disabled:bg-gray-400"
                    disabled>
                Simpan Transaksi
            </button>
        </form>
    </div>
</x-kasir-layout>

<script>
document.addEventListener('alpine:init', () => {
    Alpine.data('customerSearch', () => ({
        search: '',
        clients: @json($clients),
        filteredClients: [],
        showResults: false,

        init() {
            this.filteredClients = this.clients;
        },

        searchClients() {
            const term = this.search.toLowerCase().trim();
            if (!term) {
                this.filteredClients = this.clients;
                this.showResults = false;
                return;
            }

            this.filteredClients = this.clients.filter(c =>
                c.name.toLowerCase().includes(term) ||
                (c.phone && c.phone.includes(term))
            );
            this.showResults = true;
        },

        selectClient(client) {
            this.search = client.name;
            this.showResults = false;
            selectedClientPoint = parseInt(client.point) || 0;
            document.getElementById('selected_client_id').value = client.id;
            document.getElementById('point-display').textContent = `${selectedClientPoint} Poin`;
            document.getElementById('point-info').classList.remove('hidden');
            document.getElementById('use_point').checked = false;
            document.getElementById('point-custom-box').classList.add('hidden');
            document.getElementById('points_used_input').value = 0;
            updatePayment();
        }
    }));
});

const subtotal = {{ $total }};
const pointValue = {{ $pointValue }};
const rewardPercent = {{ $pointRewardPercent }};
const displayInput = document.getElementById('amount_received_display');
const hiddenInput = document.getElementById('amount_received_hidden');
const submitBtn = document.getElementById('submit-btn');
const kembalianEl = document.getElementById('kembalian');
const usePointCheckbox = document.getElementById('use_point');
const pointsInput = document.getElementById('points_used_input');
const pointsHidden = document.getElementById('points_used_hidden');
let selectedClientPoint = 0;
let selectedPaymentIsCash = document.querySelector('.payment-method-btn.border-orange-500')?.dataset.isCash === '1';
let finalTotal = subtotal;

function formatRupiah(num) {
    return Math.max(0, Math.floor(num)).toString().replace(/\B(?=(\d{3})+(?!\d))/g, ".");
}

function selectedPoints() {
    if (!usePointCheckbox.checked) {
        return 0;
    }

    const maxPoints = Math.min(selectedClientPoint, Math.floor(subtotal / pointValue));
    const requested = parseInt(pointsInput.value) || 0;

    return Math.max(0, Math.min(requested, maxPoints));
}

function updatePayment() {
    const maxPoints = Math.min(selectedClientPoint, Math.floor(subtotal / pointValue));
    document.getElementById('max-point-help').textContent = `Maksimal ${maxPoints} poin.`;
    pointsInput.max = maxPoints;

    const points = selectedPoints();
    const pointDeduction = points * pointValue;
    finalTotal = Math.max(0, subtotal - pointDeduction);
    pointsHidden.value = points;

    document.getElementById('point-deduction-row').classList.toggle('hidden', pointDeduction <= 0);
    document.getElementById('point-deduction-row').classList.toggle('flex', pointDeduction > 0);
    document.getElementById('point-deduction-display').textContent = `- Rp ${formatRupiah(pointDeduction)}`;
    document.getElementById('total-display').textContent = `Rp ${formatRupiah(finalTotal)}`;

    const earned = points > 0 ? 0 : Math.floor((finalTotal * (rewardPercent / 100)) / pointValue);
    document.getElementById('point-earned-preview').textContent = earned > 0
        ? `Pelanggan akan mendapatkan ${earned} poin.`
        : (points > 0 ? 'Pelanggan tidak mendapatkan poin karena memakai poin.' : '');

    if (!selectedPaymentIsCash) {
        hiddenInput.value = finalTotal;
        displayInput.value = formatRupiah(finalTotal);
    }

    const received = parseInt(hiddenInput.value) || 0;
    const change = received - finalTotal;
    kembalianEl.textContent = change >= 0 ? `Rp ${formatRupiah(change)}` : 'Rp 0';
    submitBtn.disabled = received < finalTotal;
}

function selectPaymentMethod(button) {
    document.querySelectorAll('.payment-method-btn').forEach(btn => {
        btn.classList.remove('border-orange-500', 'text-orange-600', 'bg-orange-50');
        btn.classList.add('border-gray-200', 'text-gray-700');
    });

    button.classList.add('border-orange-500', 'text-orange-600', 'bg-orange-50');
    button.classList.remove('border-gray-200', 'text-gray-700');

    document.getElementById('payment_method').value = button.dataset.code;
    selectedPaymentIsCash = button.dataset.isCash === '1';
    document.getElementById('cash-quick-box').classList.toggle('hidden', !selectedPaymentIsCash);
    updatePayment();
}

function setExactAmount() {
    hiddenInput.value = finalTotal;
    displayInput.value = formatRupiah(finalTotal);
    updatePayment();
}

function setRoundedAmount() {
    const rounded = Math.ceil(finalTotal / 10000) * 10000;
    hiddenInput.value = rounded;
    displayInput.value = formatRupiah(rounded);
    updatePayment();
}

function resetAmount() {
    hiddenInput.value = 0;
    displayInput.value = '0';
    updatePayment();
}

function addQuickAmount(amt) {
    let current = parseInt(hiddenInput.value) || 0;
    hiddenInput.value = current + amt;
    displayInput.value = formatRupiah(current + amt);
    updatePayment();
}

usePointCheckbox.addEventListener('change', () => {
    document.getElementById('point-custom-box').classList.toggle('hidden', !usePointCheckbox.checked);
    if (!usePointCheckbox.checked) {
        pointsInput.value = 0;
    }
    updatePayment();
});

pointsInput.addEventListener('input', updatePayment);

document.addEventListener('DOMContentLoaded', () => {
    updatePayment();
});
</script>
