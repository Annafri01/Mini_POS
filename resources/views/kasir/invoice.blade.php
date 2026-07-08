<x-kasir-layout>
    @php
        $customerPhone = preg_replace('/\D+/', '', $invoice->clientData?->phone ?? '');
        if (str_starts_with($customerPhone, '0')) {
            $customerPhone = '62'.substr($customerPhone, 1);
        }

        $receiptLines = [
            config('app.name'),
            'Invoice: '.$invoice->no_invoice,
            'Tanggal: '.$invoice->transaction_date->format('d/m/Y H:i'),
            'Kasir: '.$invoice->user?->name,
            'Member: '.($invoice->clientData?->name ?? 'Umum'),
            '',
            'Daftar Belanja:',
        ];

        foreach ($invoice->sellings as $selling) {
            $receiptLines[] = '- '.$selling->product?->name.' x'.$selling->qty.' = Rp '.number_format($selling->subtotal, 0, ',', '.');
        }

        $receiptLines = array_merge($receiptLines, [
            '',
            'Subtotal: Rp '.number_format($invoice->subtotal, 0, ',', '.'),
            'Potongan Poin: Rp '.number_format($invoice->point_deduction, 0, ',', '.'),
            'Total: Rp '.number_format($invoice->total, 0, ',', '.'),
            'Dibayar: Rp '.number_format($invoice->amount_received, 0, ',', '.'),
            'Kembalian: Rp '.number_format($invoice->change, 0, ',', '.'),
            'Metode: '.strtoupper($invoice->payment_method),
            'Poin Didapat: '.$invoice->point_earned,
            '',
            'Terima kasih.',
        ]);

        $receiptText = implode("\n", $receiptLines);
        $whatsappUrl = $customerPhone
            ? 'https://wa.me/'.$customerPhone.'?text='.rawurlencode($receiptText)
            : 'https://wa.me/?text='.rawurlencode($receiptText);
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

        #receipt-card {
            box-shadow: none !important;
            border-radius: 0 !important;
        }
    }
    </style>

    <div class="max-w-md mx-auto px-4 py-8 md:mb-20">
        <div id="receipt-card" class="bg-white rounded-md shadow-sm p-6 text-gray-800">
            <div class="text-center border-b border-dashed pb-5">
                <div class="text-2xl font-bold">{{ config('app.name') }}</div>
                <p class="text-sm text-gray-500">Bukti Pembayaran</p>
                <p class="mt-3 font-mono text-sm">{{ $invoice->no_invoice }}</p>
            </div>

            <div class="py-5 space-y-2 text-sm border-b border-dashed">
                <div class="flex justify-between gap-4">
                    <span class="text-gray-500">Tanggal</span>
                    <span class="text-right">{{ $invoice->transaction_date->format('d M Y H:i') }}</span>
                </div>
                <div class="flex justify-between gap-4">
                    <span class="text-gray-500">Kasir</span>
                    <span class="text-right">{{ $invoice->user?->name }}</span>
                </div>
                <div class="flex justify-between gap-4">
                    <span class="text-gray-500">Member</span>
                    <span class="text-right">{{ $invoice->clientData?->name ?? 'Umum' }}</span>
                </div>
            </div>

            <div class="py-5 border-b border-dashed">
                <h2 class="font-semibold mb-3">Daftar Belanja</h2>
                <div class="space-y-3">
                    @foreach ($invoice->sellings as $selling)
                        <div class="flex justify-between gap-4 text-sm">
                            <div>
                                <p class="font-medium">{{ $selling->product?->name }}</p>
                                <p class="text-gray-500">{{ $selling->qty }} x Rp {{ number_format($selling->selling_price, 0, ',', '.') }}</p>
                            </div>
                            <p class="font-semibold">Rp {{ number_format($selling->subtotal, 0, ',', '.') }}</p>
                        </div>
                    @endforeach
                </div>
            </div>

            <div class="py-5 space-y-2 border-b border-dashed">
                <div class="flex justify-between text-sm">
                    <span>Subtotal</span>
                    <span>Rp {{ number_format($invoice->subtotal, 0, ',', '.') }}</span>
                </div>
                <div class="flex justify-between text-sm text-purple-600">
                    <span>Potongan Poin</span>
                    <span>- Rp {{ number_format($invoice->point_deduction, 0, ',', '.') }}</span>
                </div>
                <div class="flex justify-between text-lg font-bold">
                    <span>Total</span>
                    <span class="text-orange-600">Rp {{ number_format($invoice->total, 0, ',', '.') }}</span>
                </div>
                <div class="flex justify-between text-sm">
                    <span>Dibayar</span>
                    <span>Rp {{ number_format($invoice->amount_received, 0, ',', '.') }}</span>
                </div>
                <div class="flex justify-between text-sm">
                    <span>Kembalian</span>
                    <span>Rp {{ number_format($invoice->change, 0, ',', '.') }}</span>
                </div>
            </div>

            <div class="pt-5 space-y-2 text-sm">
                <div class="flex justify-between">
                    <span class="text-gray-500">Metode</span>
                    <span class="font-semibold uppercase">{{ $invoice->payment_method }}</span>
                </div>
                <div class="flex justify-between">
                    <span class="text-gray-500">Poin Didapat</span>
                    <span class="font-semibold text-green-600">+{{ $invoice->point_earned }} poin</span>
                </div>
                <div class="flex justify-between">
                    <span class="text-gray-500">Total Poin</span>
                    <span class="font-semibold text-green-600">{{ $invoice->clientData?->point + $invoice->point_earned }} poin</span>
                </div>
            </div>
        </div>

        <div class="no-print mt-6 grid gap-3">
            <a href="{{ $whatsappUrl }}" target="_blank"
               class="w-full rounded-md bg-green-500 px-4 py-4 text-center font-semibold text-white transition hover:bg-green-600">
                Kirim via WhatsApp
            </a>

            <button type="button" onclick="window.print()"
                    class="w-full rounded-md border border-gray-200 bg-white px-4 py-4 font-semibold text-gray-700 transition hover:bg-gray-50">
                Cetak / Simpan Struk
            </button>

            <a href="{{ route('kasir.index') }}"
               class="w-full rounded-md bg-orange-500 px-4 py-4 text-center font-semibold text-white transition hover:bg-orange-600">
                Selesai & Kembali ke Kasir
            </a>
        </div>
    </div>
</x-kasir-layout>

<script>
localStorage.removeItem('pos_cart');
</script>
