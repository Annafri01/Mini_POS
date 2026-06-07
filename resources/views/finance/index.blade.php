<x-kasir-layout>
    <div class="max-w-7xl mx-auto px-4 py-6 md:mb-20">
        <div class="mb-6 flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
            {{-- <div>
                <p class="mt-1 text-gray-500">Laporan shift, harian, bulanan, tahunan, laba rugi, arus kas, dan buku besar ringkas</p>
            </div> --}}
            <form method="GET" action="{{ route('finance.index') }}" class="grid grid-cols-4 w-full items-center gap-2">
                <input type="date" name="date" value="{{ $date->format('Y-m-d') }}" class="col-span-2 w-full rounded-md border-gray-300 px-3 py-2 text-sm focus:border-orange-500 focus:ring-orange-500">
                {{-- <input type="number" name="month" min="1" max="12" value="{{ $month }}" class="rounded-md border-gray-300 px-3 py-2 text-sm focus:border-orange-500 focus:ring-orange-500">
                <input type="number" name="year" min="2000" value="{{ $year }}" class="rounded-md border-gray-300 px-3 py-2 text-sm focus:border-orange-500 focus:ring-orange-500"> --}}
                <select name="chart_period" class="rounded-md border-gray-300 px-3 py-2 text-sm focus:border-orange-500 focus:ring-orange-500">
                    <option value="day" @selected($chartPeriod === 'day')>Harian</option>
                    <option value="week" @selected($chartPeriod === 'week')>Mingguan</option>
                    <option value="month" @selected($chartPeriod === 'month')>Bulanan</option>
                    <option value="year" @selected($chartPeriod === 'year')>Tahunan</option>
                </select>
                <button class="rounded-md bg-orange-500 px-4 py-2 text-sm font-semibold text-white hover:bg-orange-600">Filter</button>
                {{-- <a href="{{ route('kasir.pengaturan') }}" class="text-center rounded-md border border-orange-200 bg-white px-4 py-2 text-sm font-semibold text-orange-600 hover:bg-orange-50">Pengaturan</a> --}}
            </form>
        </div>

        <div class="grid gap-4 md:grid-cols-2 xl:grid-cols-4">
            @foreach ([
                ['Harian', $dailyTotal, $dailyCashIn, $dailyCashOut, $dailyNetTotal, 'bg-orange-50 text-orange-700'],
                ['Bulanan', $monthlyTotal, $monthlyCashIn, $monthlyCashOut, $monthlyNetTotal, 'bg-blue-50 text-blue-700'],
                ['Tahunan', $yearlyTotal, $yearlyCashIn, $yearlyCashOut, $yearlyNetTotal, 'bg-green-50 text-green-700'],
            ] as [$label, $sales, $periodCashIn, $periodCashOut, $netTotal, $class])
                <div class="rounded-md bg-white p-5 shadow-sm">
                    <p class="text-sm {{ $class }} inline-block rounded-md px-2 py-1">{{ $label }}</p>
                    <div class="mt-4 space-y-2 text-sm text-gray-600">
                        <div class="flex justify-between gap-3"><span>Penjualan</span><span class="font-semibold text-gray-800">Rp {{ number_format($sales, 0, ',', '.') }}</span></div>
                        <div class="flex justify-between gap-3"><span>Kas Masuk</span><span class="font-semibold text-green-600">Rp {{ number_format($periodCashIn, 0, ',', '.') }}</span></div>
                        <div class="flex justify-between gap-3"><span>Kas Keluar</span><span class="font-semibold text-red-600">Rp {{ number_format($periodCashOut, 0, ',', '.') }}</span></div>
                    </div>
                    <div class="mt-4 border-t pt-3">
                        <p class="text-xs font-semibold uppercase tracking-wide text-gray-400">Bersih</p>
                        <p class="mt-1 text-2xl font-bold text-gray-800">Rp {{ number_format($netTotal, 0, ',', '.') }}</p>
                    </div>
                </div>
            @endforeach

            <div class="rounded-md bg-white p-5 shadow-sm">
                <p class="inline-block rounded-md bg-purple-50 px-2 py-1 text-sm text-purple-700">Arus Kas</p>
                <p class="mt-4 text-2xl font-bold text-gray-800">Rp {{ number_format($cashFlow, 0, ',', '.') }}</p>
                <div class="mt-4 space-y-2 text-sm text-gray-600">
                    <div class="flex justify-between gap-3"><span>Kas Masuk Total</span><span class="font-semibold text-green-600">Rp {{ number_format($cashIn, 0, ',', '.') }}</span></div>
                    <div class="flex justify-between gap-3"><span>Kas Keluar Total</span><span class="font-semibold text-red-600">Rp {{ number_format($cashOut, 0, ',', '.') }}</span></div>
                </div>
            </div>
        </div>

        <div class="mt-6 grid gap-6 xl:grid-cols-2">
            <section class="rounded-md bg-white p-5 shadow-sm">
                <div class="flex items-center justify-between gap-4">
                    <h2 class="text-lg font-semibold text-gray-800">Grafik Keuangan</h2>
                    <span class="rounded-md bg-gray-100 px-2 py-1 text-xs font-semibold text-gray-600">{{ ucfirst($chartPeriod) }}</span>
                </div>
                <div id="finance-chart" class="mt-4 min-h-80"></div>
            </section>

            <section class="rounded-md bg-white p-5 shadow-sm">
                <div class="flex items-center justify-between gap-4">
                    <h2 class="text-lg font-semibold text-gray-800">Grafik Penjualan</h2>
                    <span class="rounded-md bg-orange-50 px-2 py-1 text-xs font-semibold text-orange-700">Qty</span>
                </div>
                <div id="sales-chart" class="mt-4 min-h-80"></div>
            </section>
        </div>

        <div class="mt-6 grid gap-6 xl:grid-cols-3">
            <section class="rounded-md bg-white p-5 shadow-sm">
                <h2 class="text-lg font-semibold text-gray-800">Grafik Item</h2>
                <div id="item-chart" class="mt-4 min-h-80"></div>
            </section>

            <section class="rounded-md bg-white p-5 shadow-sm">
                <h2 class="text-lg font-semibold text-gray-800">Grafik Kategori</h2>
                <div id="period-category-chart" class="mt-4 min-h-80"></div>
            </section>

            <section class="rounded-md bg-white p-5 shadow-sm">
                <h2 class="text-lg font-semibold text-gray-800">Grafik Arus Kas</h2>
                <div id="cash-flow-chart" class="mt-4 min-h-80"></div>
            </section>
        </div>

        <div class="mt-6 grid gap-6 lg:grid-cols-2">
            <section class="rounded-md bg-white p-5 shadow-sm">
                <div class="flex items-center justify-between gap-4">
                    <h2 class="text-lg font-semibold text-gray-800">Laba Rugi Ringkas</h2>
                    <a href="{{ route('finance.profit-loss', ['date' => $date->format('Y-m-d')]) }}" class="text-sm font-semibold text-orange-600 hover:text-orange-700">Lihat Detail</a>
                </div>
                <div class="mt-4 space-y-3 text-sm">
                    <div class="flex justify-between"><span>Pendapatan Kotor</span><span>Rp {{ number_format($grossRevenue, 0, ',', '.') }}</span></div>
                    <div class="flex justify-between"><span>Estimasi Laba Produk</span><span>Rp {{ number_format($profitEstimate, 0, ',', '.') }}</span></div>
                    <div class="flex justify-between"><span>Uang Masuk Manual</span><span>Rp {{ number_format($cashIn, 0, ',', '.') }}</span></div>
                    <div class="flex justify-between"><span>Uang Keluar Manual</span><span>Rp {{ number_format($cashOut, 0, ',', '.') }}</span></div>
                </div>
            </section>

            <section class="rounded-md bg-white p-5 shadow-sm">
                <div class="flex items-center justify-between gap-4">
                    <h2 class="text-lg font-semibold text-gray-800">Neraca Kas Ringkas</h2>
                    <a href="{{ route('finance.cash-balance', ['date' => $date->format('Y-m-d')]) }}" class="text-sm font-semibold text-orange-600 hover:text-orange-700">Lihat Detail</a>
                </div>
                <div class="mt-4 space-y-3 text-sm">
                    <div class="flex justify-between"><span>Penjualan Cash</span><span>Rp {{ number_format($cashTotal, 0, ',', '.') }}</span></div>
                    <div class="flex justify-between"><span>Penjualan QRIS</span><span>Rp {{ number_format($qrisTotal, 0, ',', '.') }}</span></div>
                    <div class="flex justify-between"><span>Kas Masuk</span><span>Rp {{ number_format($cashIn, 0, ',', '.') }}</span></div>
                    <div class="flex justify-between"><span>Kas Keluar</span><span>Rp {{ number_format($cashOut, 0, ',', '.') }}</span></div>
                </div>
            </section>
        </div>

        <div class="mt-6 grid gap-6 lg:grid-cols-3">
            <section class="rounded-md bg-white p-5 shadow-sm">
                <h2 class="text-lg font-semibold text-gray-800">Item Paling Laku</h2>
                <div class="mt-4 space-y-3">
                    @forelse($bestItems as $item)
                        <div class="flex justify-between gap-4 text-sm">
                            <div>
                                <p class="font-semibold text-gray-800">{{ $item['name'] }}</p>
                                <p class="text-gray-500">{{ $item['qty'] }} terjual</p>
                            </div>
                            <p class="font-semibold text-orange-600">Rp {{ number_format($item['subtotal'], 0, ',', '.') }}</p>
                        </div>
                    @empty
                        <p class="text-sm text-gray-500">Belum ada penjualan pada tanggal ini.</p>
                    @endforelse
                </div>
            </section>

            <section class="rounded-md bg-white p-5 shadow-sm">
                <h2 class="text-lg font-semibold text-gray-800">Kategori Paling Laku</h2>
                <div class="mt-4 space-y-3">
                    @forelse($bestCategories->take(5) as $category)
                        <div class="flex justify-between gap-4 text-sm">
                            <div class="flex items-center gap-2">
                                <span class="h-3 w-3 rounded-full" style="background-color: {{ $category['color'] }}"></span>
                                <span class="font-semibold text-gray-800">{{ $category['name'] }}</span>
                            </div>
                            <span class="font-semibold">{{ $category['qty'] }} item</span>
                        </div>
                    @empty
                        <p class="text-sm text-gray-500">Belum ada kategori terjual pada tanggal ini.</p>
                    @endforelse
                </div>
            </section>

            <section class="rounded-md bg-white p-5 shadow-sm">
                <h2 class="text-lg font-semibold text-gray-800">Grafik Per Kategori</h2>
                @php($maxCategoryQty = max(1, $categoryChart->max('qty') ?? 1))
                <div class="mt-4 space-y-3">
                    @forelse($categoryChart as $category)
                        <div>
                            <div class="mb-1 flex justify-between text-xs text-gray-500">
                                <span>{{ $category['name'] }}</span>
                                <span>{{ $category['qty'] }}</span>
                            </div>
                            <div class="h-3 overflow-hidden rounded-full bg-gray-100">
                                <div class="h-full rounded-full" style="width: {{ ($category['qty'] / $maxCategoryQty) * 100 }}%; background-color: {{ $category['color'] }}"></div>
                            </div>
                        </div>
                    @empty
                        <p class="text-sm text-gray-500">Grafik belum tersedia.</p>
                    @endforelse
                </div>
            </section>
        </div>

        <div class="mt-6 grid gap-6 lg:grid-cols-2">
            <section class="rounded-md bg-white shadow-sm">
                <div class="flex items-center justify-between gap-4 border-b p-5">
                    <div>
                        <h2 class="text-lg font-semibold text-gray-800">Laporan Buka/Tutup Kasir</h2>
                        <p class="text-sm text-gray-500">Filter hari ini: {{ $date->format('d M Y') }}</p>
                    </div>
                    <a href="{{ route('finance.index') }}" class="text-sm font-semibold text-orange-600 hover:text-orange-700">Hari Ini</a>
                </div>
                <div class="divide-y">
                    @forelse($todayShifts as $shift)
                        <a href="{{ route('kasir.shift.receipt', $shift) }}" class="block p-4 hover:bg-orange-50">
                            <div class="flex justify-between gap-4">
                                <div>
                                    <p class="font-semibold">{{ $shift->user?->name }}</p>
                                    <p class="text-sm text-gray-500">{{ $shift->opened_at->format('d M Y H:i') }} - {{ $shift->closed_at?->format('H:i') ?? 'Berjalan' }}</p>
                                </div>
                                <span class="h-fit rounded-md px-2 py-1 text-xs font-semibold {{ $shift->status === 'open' ? 'bg-green-100 text-green-700' : 'bg-gray-100 text-gray-600' }}">{{ $shift->status }}</span>
                            </div>
                        </a>
                    @empty
                        <div class="p-6 text-sm text-gray-500">Tidak ada shift pada tanggal ini.</div>
                    @endforelse
                </div>
            </section>

            <section class="rounded-md bg-white shadow-sm">
                <div class="flex items-center justify-between gap-4 border-b p-5">
                    <h2 class="text-lg font-semibold text-gray-800">Buku Besar Kas</h2>
                    <a href="{{ route('finance.ledger', ['date' => $date->format('Y-m-d')]) }}" class="text-sm font-semibold text-orange-600 hover:text-orange-700">Lihat Detail</a>
                </div>
                <div class="divide-y">
                    @foreach($movements as $movement)
                        <div class="p-4">
                            <div class="flex justify-between gap-4">
                                <div>
                                    <p class="font-semibold">{{ $movement->name }}</p>
                                    <p class="text-sm text-gray-500">{{ $movement->user?->name }} - {{ $movement->occurred_at->format('d M Y H:i') }}</p>
                                </div>
                                <p class="font-bold {{ $movement->type === 'in' ? 'text-green-600' : 'text-red-600' }}">
                                    {{ $movement->type === 'in' ? '+' : '-' }} Rp {{ number_format($movement->amount, 0, ',', '.') }}
                                </p>
                            </div>
                        </div>
                    @endforeach
                </div>
            </section>
        </div>
    </div>
</x-kasir-layout>

<script src="https://cdn.jsdelivr.net/npm/apexcharts"></script>
<script>
document.addEventListener('DOMContentLoaded', () => {
    const rupiah = (value) => `Rp ${Number(value || 0).toLocaleString('id-ID')}`;
    const financeChart = @json($financeChart);
    const salesChart = @json($salesChart);
    const itemChart = @json($itemChart);
    const categoryChart = @json($periodCategories);
    const cashFlowChart = @json($cashFlowChart);
    const itemLabels = itemChart.length ? itemChart.map((item) => item.name) : ['Belum ada data'];
    const itemSeries = itemChart.length ? itemChart.map((item) => item.qty) : [0];
    const categoryLabels = categoryChart.length ? categoryChart.map((category) => category.name) : ['Belum ada data'];
    const categorySeries = categoryChart.length ? categoryChart.map((category) => category.qty) : [0];
    const categoryColors = categoryChart.length ? categoryChart.map((category) => category.color) : ['#e5e7eb'];
    const baseChart = {
        chart: {
            toolbar: { show: false },
            fontFamily: 'Figtree, sans-serif',
        },
        dataLabels: { enabled: false },
        grid: { borderColor: '#f3f4f6' },
        legend: { position: 'top' },
        noData: { text: 'Belum ada data' },
    };

    new ApexCharts(document.querySelector('#finance-chart'), {
        ...baseChart,
        chart: { ...baseChart.chart, type: 'area', height: 320 },
        colors: ['#f97316', '#16a34a'],
        stroke: { curve: 'smooth', width: 3 },
        series: [
            { name: 'Pendapatan', data: financeChart.revenue },
            { name: 'Estimasi Laba', data: financeChart.profit },
        ],
        xaxis: { categories: financeChart.labels },
        yaxis: { labels: { formatter: rupiah } },
        tooltip: { y: { formatter: rupiah } },
    }).render();

    new ApexCharts(document.querySelector('#sales-chart'), {
        ...baseChart,
        chart: { ...baseChart.chart, type: 'bar', height: 320 },
        colors: ['#2563eb'],
        plotOptions: { bar: { borderRadius: 4, columnWidth: '55%' } },
        series: [{ name: 'Item Terjual', data: salesChart.qty }],
        xaxis: { categories: salesChart.labels },
        yaxis: { labels: { formatter: (value) => Number(value || 0).toLocaleString('id-ID') } },
    }).render();

    new ApexCharts(document.querySelector('#item-chart'), {
        ...baseChart,
        chart: { ...baseChart.chart, type: 'bar', height: 320 },
        colors: ['#0f766e'],
        plotOptions: { bar: { horizontal: true, borderRadius: 4 } },
        series: [{ name: 'Terjual', data: itemSeries }],
        xaxis: { categories: itemLabels },
    }).render();

    new ApexCharts(document.querySelector('#period-category-chart'), {
        ...baseChart,
        chart: { ...baseChart.chart, type: 'donut', height: 320 },
        colors: categoryColors,
        labels: categoryLabels,
        series: categorySeries,
        tooltip: { y: { formatter: (value) => `${Number(value || 0).toLocaleString('id-ID')} item` } },
    }).render();

    new ApexCharts(document.querySelector('#cash-flow-chart'), {
        ...baseChart,
        chart: { ...baseChart.chart, type: 'line', height: 320 },
        colors: ['#f97316', '#16a34a', '#dc2626', '#4f46e5'],
        stroke: { curve: 'smooth', width: 3 },
        series: [
            { name: 'Penjualan', data: cashFlowChart.sales },
            { name: 'Kas Masuk', data: cashFlowChart.cashIn },
            { name: 'Kas Keluar', data: cashFlowChart.cashOut },
            { name: 'Arus Bersih', data: cashFlowChart.net },
        ],
        xaxis: { categories: cashFlowChart.labels },
        yaxis: { labels: { formatter: rupiah } },
        tooltip: { y: { formatter: rupiah } },
    }).render();
});
</script>
