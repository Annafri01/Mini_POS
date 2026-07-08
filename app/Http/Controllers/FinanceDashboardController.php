<?php

namespace App\Http\Controllers;

use App\Models\CashMovement;
use App\Models\CashShift;
use App\Models\Invoice;
use App\Models\Selling;
use Illuminate\Support\Carbon;
// use Illuminate\Support\CarbonPeriod;
use Carbon\CarbonPeriod;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\View\View;

class FinanceDashboardController extends Controller
{
    public function index(Request $request): View
    {
        $this->authorizeAdminAccess();

        $date = $request->date('date') ?? today();
        $month = $request->integer('month', now()->month);
        $year = $request->integer('year', now()->year);
        $chartPeriod = (string) $request->string('chart_period');
        $chartPeriod = in_array($chartPeriod, ['day', 'week', 'month', 'year'], true) ? $chartPeriod : 'day';

        $dailyInvoices = Invoice::whereDate('transaction_date', $date)->get();
        $monthlyInvoices = Invoice::whereYear('transaction_date', $year)->whereMonth('transaction_date', $month)->get();
        $yearlyInvoices = Invoice::whereYear('transaction_date', $year)->get();
        $dailyCashIn = CashMovement::whereDate('occurred_at', $date)->where('type', 'in')->sum('amount');
        $dailyCashOut = CashMovement::whereDate('occurred_at', $date)->where('type', 'out')->sum('amount');
        $monthlyCashIn = CashMovement::whereYear('occurred_at', $year)->whereMonth('occurred_at', $month)->where('type', 'in')->sum('amount');
        $monthlyCashOut = CashMovement::whereYear('occurred_at', $year)->whereMonth('occurred_at', $month)->where('type', 'out')->sum('amount');
        $yearlyCashIn = CashMovement::whereYear('occurred_at', $year)->where('type', 'in')->sum('amount');
        $yearlyCashOut = CashMovement::whereYear('occurred_at', $year)->where('type', 'out')->sum('amount');
        $shifts = CashShift::with('user')->latest('opened_at')->limit(20)->get();
        $movements = CashMovement::with(['user', 'cashShift'])->latest('occurred_at')->limit(30)->get();
        $todayShifts = CashShift::with('user')
            ->whereDate('opened_at', $date)
            ->latest('opened_at')
            ->get();

        $cashIn = CashMovement::where('type', 'in')->sum('amount');
        $cashOut = CashMovement::where('type', 'out')->sum('amount');
        $grossRevenue = Invoice::sum('total');
        $periodSellings = Selling::with(['product.categories', 'invoice'])
            ->whereHas('invoice', function ($query) use ($date) {
                $query->whereDate('transaction_date', $date);
            })
            ->get();
        $allSellings = Selling::with('product')->get();
        $profitEstimate = $this->profitFromSellings($allSellings);
        $bestItems = $this->bestItems($periodSellings);
        $bestCategories = $this->bestCategories($periodSellings);
        $categoryChart = $bestCategories->take(8);
        $chartRange = $this->chartRange($chartPeriod, $date, $month, $year);
        $chartInvoices = Invoice::with('sellings.product')
            ->whereBetween('transaction_date', [$chartRange['start'], $chartRange['end']])
            ->get();
        $chartSellings = $chartInvoices->flatMap->sellings;
        $chartMovements = CashMovement::whereBetween('occurred_at', [$chartRange['start'], $chartRange['end']])->get();
        $financeChart = $this->financeChart($chartInvoices, $chartRange);
        $salesChart = $this->salesChart($chartInvoices, $chartRange);
        $itemChart = $this->bestItems($chartSellings)->take(8)->values();
        $periodCategories = $this->bestCategories(
            Selling::with('product.categories')
                ->whereHas('invoice', function ($query) use ($chartRange) {
                    $query->whereBetween('transaction_date', [$chartRange['start'], $chartRange['end']]);
                })
                ->get()
        )->take(8)->values();
        $cashFlowChart = $this->cashFlowChart($chartInvoices, $chartMovements, $chartRange);

        return view('finance.index', [
            'date' => $date,
            'month' => $month,
            'year' => $year,
            'dailyTotal' => $dailyInvoices->sum('total'),
            'dailyCashIn' => $dailyCashIn,
            'dailyCashOut' => $dailyCashOut,
            'dailyNetTotal' => $dailyInvoices->sum('total') + $dailyCashIn - $dailyCashOut,
            'monthlyTotal' => $monthlyInvoices->sum('total'),
            'monthlyCashIn' => $monthlyCashIn,
            'monthlyCashOut' => $monthlyCashOut,
            'monthlyNetTotal' => $monthlyInvoices->sum('total') + $monthlyCashIn - $monthlyCashOut,
            'yearlyTotal' => $yearlyInvoices->sum('total'),
            'yearlyCashIn' => $yearlyCashIn,
            'yearlyCashOut' => $yearlyCashOut,
            'yearlyNetTotal' => $yearlyInvoices->sum('total') + $yearlyCashIn - $yearlyCashOut,
            'cashTotal' => Invoice::where('payment_method', 'cash')->sum('total'),
            'qrisTotal' => Invoice::where('payment_method', 'qris')->sum('total'),
            'cashIn' => $cashIn,
            'cashOut' => $cashOut,
            'grossRevenue' => $grossRevenue,
            'profitEstimate' => $profitEstimate,
            'cashFlow' => $grossRevenue + $cashIn - $cashOut,
            'shifts' => $shifts,
            'movements' => $movements,
            'todayShifts' => $todayShifts,
            'bestItems' => $bestItems,
            'bestCategories' => $bestCategories,
            'categoryChart' => $categoryChart,
            'chartPeriod' => $chartPeriod,
            'financeChart' => $financeChart,
            'salesChart' => $salesChart,
            'itemChart' => $itemChart,
            'periodCategories' => $periodCategories,
            'cashFlowChart' => $cashFlowChart,
        ]);
    }

    public function profitLoss(Request $request): View
    {
        $this->authorizeAdminAccess();

        $date = $request->date('date') ?? today();
        $invoices = Invoice::with('sellings.product')
            ->whereDate('transaction_date', $date)
            ->latest('transaction_date')
            ->get();
        $sellings = $invoices->flatMap->sellings;
        $cashIn = CashMovement::whereDate('occurred_at', $date)->where('type', 'in')->sum('amount');
        $cashOut = CashMovement::whereDate('occurred_at', $date)->where('type', 'out')->sum('amount');
        $revenue = $invoices->sum('total');
        $costOfGoods = $sellings->sum(fn ($selling) => ($selling->product?->buy_price ?? 0) * $selling->qty);
        $grossProfit = $revenue - $costOfGoods;
        $netProfit = $grossProfit + $cashIn - $cashOut;

        return view('finance.profit-loss', compact('date', 'invoices', 'cashIn', 'cashOut', 'revenue', 'costOfGoods', 'grossProfit', 'netProfit'));
    }

    public function cashBalance(Request $request): View
    {
        $this->authorizeAdminAccess();

        $date = $request->date('date') ?? today();
        $shifts = CashShift::with(['user', 'invoices', 'cashMovements'])
            ->whereDate('opened_at', $date)
            ->latest('opened_at')
            ->get();
        $movements = CashMovement::with(['user', 'cashShift.user'])
            ->whereDate('occurred_at', $date)
            ->latest('occurred_at')
            ->get();

        $openingBalance = $shifts->sum('opening_balance');
        $cashSales = $shifts->flatMap->invoices->where('payment_method', 'cash')->sum('total');
        $nonCashSales = $shifts->flatMap->invoices->where('payment_method', '!=', 'cash')->sum('total');
        $cashIn = $movements->where('type', 'in')->sum('amount');
        $cashOut = $movements->where('type', 'out')->sum('amount');
        $expectedCash = $openingBalance + $cashSales + $cashIn - $cashOut;
        $actualCash = $shifts->sum('closing_balance');
        $difference = $actualCash - $expectedCash;

        return view('finance.cash-balance', compact('date', 'shifts', 'movements', 'openingBalance', 'cashSales', 'nonCashSales', 'cashIn', 'cashOut', 'expectedCash', 'actualCash', 'difference'));
    }

    public function ledger(Request $request): View
    {
        $this->authorizeAdminAccess();

        $date = $request->date('date') ?? today();
        $movements = CashMovement::with(['user', 'cashShift.user'])
            ->whereDate('occurred_at', $date)
            ->latest('occurred_at')
            ->paginate(25)
            ->withQueryString();

        $cashIn = CashMovement::whereDate('occurred_at', $date)->where('type', 'in')->sum('amount');
        $cashOut = CashMovement::whereDate('occurred_at', $date)->where('type', 'out')->sum('amount');

        return view('finance.ledger', compact('date', 'movements', 'cashIn', 'cashOut'));
    }

    private function profitFromSellings(Collection $sellings): float
    {
        return $sellings->sum(function ($selling) {
            return ($selling->selling_price - ($selling->product?->buy_price ?? 0)) * $selling->qty;
        });
    }

    private function authorizeAdminAccess(): void
    {
        abort_unless(auth()->user()?->role === 'admin', 403);
    }

    private function bestItems(Collection $sellings): Collection
    {
        return $sellings
            ->groupBy('product_id')
            ->map(function ($items) {
                $first = $items->first();

                return [
                    'name' => $first->product?->name ?? 'Produk dihapus',
                    'qty' => $items->sum('qty'),
                    'subtotal' => $items->sum('subtotal'),
                ];
            })
            ->sortByDesc('qty')
            ->values()
            ->take(5);
    }

    private function bestCategories(Collection $sellings): Collection
    {
        return $sellings
            ->flatMap(function ($selling) {
                return $selling->product?->categories->map(function ($category) use ($selling) {
                    return [
                        'id' => $category->id,
                        'name' => $category->name,
                        'color' => $category->color ?: '#f97316',
                        'qty' => $selling->qty,
                        'subtotal' => $selling->subtotal,
                    ];
                }) ?? collect();
            })
            ->groupBy('id')
            ->map(function ($items) {
                $first = $items->first();

                return [
                    'name' => $first['name'],
                    'color' => $first['color'],
                    'qty' => $items->sum('qty'),
                    'subtotal' => $items->sum('subtotal'),
                ];
            })
            ->sortByDesc('qty')
            ->values();
    }

    /**
     * @return array{labels: array<int, string>, keys: array<int, string>, start: Carbon, end: Carbon, bucket: callable}
     */
    private function chartRange(string $period, Carbon $date, int $month, int $year): array
    {
        if ($period === 'year') {
            $start = Carbon::create($year, 1, 1)->startOfYear();
            $end = $start->copy()->endOfYear();
            $months = collect(range(1, 12));

            return [
                'labels' => $months->map(fn (int $monthNumber): string => Carbon::create($year, $monthNumber)->translatedFormat('M'))->all(),
                'keys' => $months->map(fn (int $monthNumber): string => sprintf('%04d-%02d', $year, $monthNumber))->all(),
                'start' => $start,
                'end' => $end,
                'bucket' => fn (Carbon $value): string => $value->format('Y-m'),
            ];
        }

        if ($period === 'month') {
            $start = Carbon::create($year, $month, 1)->startOfMonth();
            $end = $start->copy()->endOfMonth();
            $days = collect(CarbonPeriod::create($start, '1 day', $end));

            return [
                'labels' => $days->map(fn (Carbon $day): string => $day->format('d M'))->all(),
                'keys' => $days->map(fn (Carbon $day): string => $day->format('Y-m-d'))->all(),
                'start' => $start,
                'end' => $end,
                'bucket' => fn (Carbon $value): string => $value->format('Y-m-d'),
            ];
        }

        if ($period === 'week') {
            $start = $date->copy()->startOfWeek()->startOfDay();
            $end = $date->copy()->endOfWeek()->endOfDay();
            $days = collect(CarbonPeriod::create($start, '1 day', $end));

            return [
                'labels' => $days->map(fn (Carbon $day): string => $day->format('d M'))->all(),
                'keys' => $days->map(fn (Carbon $day): string => $day->format('Y-m-d'))->all(),
                'start' => $start,
                'end' => $end,
                'bucket' => fn (Carbon $value): string => $value->format('Y-m-d'),
            ];
        }

        $start = $date->copy()->startOfDay();
        $end = $date->copy()->endOfDay();
        $hours = collect(range(0, 23));

        return [
            'labels' => $hours->map(fn (int $hour): string => sprintf('%02d:00', $hour))->all(),
            'keys' => $hours->map(fn (int $hour): string => sprintf('%02d', $hour))->all(),
            'start' => $start,
            'end' => $end,
            'bucket' => fn (Carbon $value): string => $value->format('H'),
        ];
    }

    /**
     * @param  array{labels: array<int, string>, keys: array<int, string>, bucket: callable}  $range
     * @return array{labels: array<int, string>, revenue: array<int, float>, profit: array<int, float>}
     */
    private function financeChart(Collection $invoices, array $range): array
    {
        $revenue = array_fill_keys($range['keys'], 0);
        $profit = array_fill_keys($range['keys'], 0);
        $bucket = $range['bucket'];

        foreach ($invoices as $invoice) {
            $key = $bucket($invoice->transaction_date);
            $revenue[$key] = ($revenue[$key] ?? 0) + (float) $invoice->total;
            $profit[$key] = ($profit[$key] ?? 0) + (float) $this->profitFromSellings($invoice->sellings);
        }

        return [
            'labels' => $range['labels'],
            'revenue' => array_values($revenue),
            'profit' => array_values($profit),
        ];
    }

    /**
     * @param  array{labels: array<int, string>, keys: array<int, string>, bucket: callable}  $range
     * @return array{labels: array<int, string>, qty: array<int, int>}
     */
    private function salesChart(Collection $invoices, array $range): array
    {
        $qty = array_fill_keys($range['keys'], 0);
        $bucket = $range['bucket'];

        foreach ($invoices as $invoice) {
            $key = $bucket($invoice->transaction_date);
            $qty[$key] = ($qty[$key] ?? 0) + $invoice->sellings->sum('qty');
        }

        return [
            'labels' => $range['labels'],
            'qty' => array_values($qty),
        ];
    }

    /**
     * @param  array{labels: array<int, string>, keys: array<int, string>, bucket: callable}  $range
     * @return array{labels: array<int, string>, sales: array<int, float>, cashIn: array<int, float>, cashOut: array<int, float>, net: array<int, float>}
     */
    private function cashFlowChart(Collection $invoices, Collection $movements, array $range): array
    {
        $sales = array_fill_keys($range['keys'], 0);
        $cashIn = array_fill_keys($range['keys'], 0);
        $cashOut = array_fill_keys($range['keys'], 0);
        $bucket = $range['bucket'];

        foreach ($invoices as $invoice) {
            $key = $bucket($invoice->transaction_date);
            $sales[$key] = ($sales[$key] ?? 0) + (float) $invoice->total;
        }

        foreach ($movements as $movement) {
            $key = $bucket($movement->occurred_at);

            if ($movement->type === 'in') {
                $cashIn[$key] = ($cashIn[$key] ?? 0) + (float) $movement->amount;
            } else {
                $cashOut[$key] = ($cashOut[$key] ?? 0) + (float) $movement->amount;
            }
        }

        $net = collect($range['keys'])
            ->map(fn (string $key): float => ($sales[$key] ?? 0) + ($cashIn[$key] ?? 0) - ($cashOut[$key] ?? 0))
            ->all();

        return [
            'labels' => $range['labels'],
            'sales' => array_values($sales),
            'cashIn' => array_values($cashIn),
            'cashOut' => array_values($cashOut),
            'net' => $net,
        ];
    }
}
