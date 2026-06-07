<x-kasir-layout>
    @php
        $difference = (float) $cashShift->difference;
        $differenceSign = $difference > 0 ? '+' : ($difference < 0 ? '-' : '');
        $differenceDisplay = $differenceSign.'Rp '.number_format(abs($difference), 0, ',', '.');
        $differenceClass = $difference > 0 ? 'text-green-600' : ($difference < 0 ? 'text-red-600' : 'text-gray-800');

        $receiptText = implode("\n", [
            config('app.name'),
            'Struk Tutup Kasir',
            'Kasir: '.$cashShift->user?->name,
            'Buka: '.$cashShift->opened_at->format('d/m/Y H:i'),
            'Tutup: '.$cashShift->closed_at?->format('d/m/Y H:i'),
            'Kas Awal: Rp '.number_format($cashShift->opening_balance, 0, ',', '.'),
            'Cash: Rp '.number_format($summary['cash_sales'], 0, ',', '.'),
            'QRIS/Non Cash: Rp '.number_format($summary['non_cash_sales'], 0, ',', '.'),
            'Kas Masuk: Rp '.number_format($summary['cash_in'], 0, ',', '.'),
            'Kas Keluar: Rp '.number_format($summary['cash_out'], 0, ',', '.'),
            'Uang Sistem: Rp '.number_format($cashShift->expected_balance, 0, ',', '.'),
            'Uang Aktual: Rp '.number_format($cashShift->closing_balance, 0, ',', '.'),
            'Selisih: '.$differenceDisplay,
        ]);
    @endphp

    <style>
    @media print {
        header,
        nav,
        .no-print {
            display: none !important;
        }

        body {
            background: #fff !important;
        }

        main {
            padding: 0 !important;
        }
    }
    </style>

    <div class="max-w-md mx-auto px-4 py-8 md:mb-20">
        <div class="rounded-md bg-white p-6 shadow-sm">
            <div class="text-center border-b border-dashed pb-4">
                <div class="text-2xl font-bold">{{ config('app.name') }}</div>
                <p class="text-sm text-gray-500">Struk Tutup Kasir</p>
            </div>

            <div class="py-4 space-y-2 text-sm border-b border-dashed">
                <div class="flex justify-between"><span>Kasir</span><span>{{ $cashShift->user?->name }}</span></div>
                <div class="flex justify-between"><span>Buka</span><span>{{ $cashShift->opened_at->format('d M Y H:i') }}</span></div>
                <div class="flex justify-between"><span>Tutup</span><span>{{ $cashShift->closed_at?->format('d M Y H:i') }}</span></div>
            </div>

            <div class="py-4 space-y-2 text-sm border-b border-dashed">
                <div class="flex justify-between"><span>Kas Awal</span><span>Rp {{ number_format($cashShift->opening_balance, 0, ',', '.') }}</span></div>
                <div class="flex justify-between"><span>Pendapatan Cash</span><span>Rp {{ number_format($summary['cash_sales'], 0, ',', '.') }}</span></div>
                <div class="flex justify-between"><span>Pendapatan QRIS/Non Cash</span><span>Rp {{ number_format($summary['non_cash_sales'], 0, ',', '.') }}</span></div>
                <div class="flex justify-between"><span>Kas Masuk</span><span>Rp {{ number_format($summary['cash_in'], 0, ',', '.') }}</span></div>
                <div class="flex justify-between"><span>Kas Keluar</span><span>Rp {{ number_format($summary['cash_out'], 0, ',', '.') }}</span></div>
                <div class="flex justify-between font-bold"><span>Uang Sistem</span><span>Rp {{ number_format($cashShift->expected_balance, 0, ',', '.') }}</span></div>
                <div class="flex justify-between font-bold"><span>Uang Aktual</span><span>Rp {{ number_format($cashShift->closing_balance, 0, ',', '.') }}</span></div>
                <div class="flex justify-between font-bold {{ $differenceClass }}"><span>Selisih</span><span>{{ $differenceDisplay }}</span></div>
            </div>

            <div class="py-4 border-b border-dashed">
                <h2 class="font-semibold">Stok Habis / Hampir Habis</h2>
                <div class="mt-2 space-y-1 text-sm">
                    @forelse($lowStockProducts as $product)
                        <div class="flex justify-between"><span>{{ $product->name }}</span><span>{{ $product->stock }} {{ $product->unit }}</span></div>
                    @empty
                        <p class="text-gray-500">Tidak ada.</p>
                    @endforelse
                </div>
            </div>

            <div class="py-4">
                <label class="no-print mb-3 flex items-center gap-2 text-sm">
                    <input id="include-sold-items" type="checkbox" checked class="rounded border-gray-300 text-orange-500 focus:ring-orange-500">
                    Sertakan barang terjual saat kirim/cetak
                </label>
                <div id="sold-items-list" class="space-y-2 text-sm">
                    @foreach($summary['sold_items'] as $item)
                        <div class="flex justify-between gap-4">
                            <span>{{ $item['name'] }} x{{ $item['qty'] }}</span>
                            <span>Rp {{ number_format($item['subtotal'], 0, ',', '.') }}</span>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>

        <div class="no-print mt-5 grid gap-3">
            <a id="whatsapp-link" href="https://wa.me/?text={{ rawurlencode($receiptText) }}" target="_blank" class="rounded-md bg-green-500 px-4 py-4 text-center font-semibold text-white hover:bg-green-600">Kirim WhatsApp</a>
            <button onclick="window.print()" class="rounded-md border border-gray-200 bg-white px-4 py-4 font-semibold text-gray-700 hover:bg-gray-50">Cetak Struk</button>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button class="w-full rounded-md bg-orange-500 px-4 py-4 text-center font-semibold text-white hover:bg-orange-600">Selesai & Logout</button>
            </form>
        </div>
    </div>

    <script>
    const baseReceipt = @json($receiptText);
    const soldItems = @json($summary['sold_items']);
    const checkbox = document.getElementById('include-sold-items');
    const soldList = document.getElementById('sold-items-list');
    const whatsappLink = document.getElementById('whatsapp-link');

    function updateReceiptOptions() {
        soldList.classList.toggle('hidden', !checkbox.checked);
        const extra = checkbox.checked
            ? "\n\nBarang Terjual:\n" + soldItems.map(item => `- ${item.name} x${item.qty} = Rp ${Number(item.subtotal).toLocaleString('id-ID')}`).join("\n")
            : '';
        whatsappLink.href = `https://wa.me/?text=${encodeURIComponent(baseReceipt + extra)}`;
    }

    checkbox.addEventListener('change', updateReceiptOptions);
    updateReceiptOptions();
    </script>
</x-kasir-layout>
