<?php

namespace App\Http\Controllers;

use App\Models\CashMovement;
use App\Models\CashShift;
use App\Models\Product;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CashShiftController extends Controller
{
    public function open(Request $request): RedirectResponse
    {
        $this->normalizeMoneyInputs($request, ['opening_balance']);

        $validated = $request->validate([
            'opening_balance' => ['required', 'numeric', 'min:0'],
            'note' => ['nullable', 'string'],
        ]);

        $existingShift = CashShift::where('user_id', auth()->id())
            ->where('status', 'open')
            ->first();

        if ($existingShift) {
            return back()->with('status', 'Kasir sudah dibuka.');
        }

        CashShift::create([
            'user_id' => auth()->id(),
            'opening_balance' => $validated['opening_balance'],
            'expected_balance' => $validated['opening_balance'],
            'note' => $validated['note'] ?? null,
            'status' => 'open',
        ]);

        return back()->with('status', 'Kasir berhasil dibuka.');
    }

    public function movement(Request $request): RedirectResponse
    {
        $this->normalizeMoneyInputs($request, ['amount']);

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'type' => ['required', 'in:in,out'],
            'amount' => ['required', 'numeric', 'min:1'],
            'note' => ['nullable', 'string'],
        ]);

        $shift = $this->currentShift();

        if (! $shift) {
            return back()->withErrors(['cash_shift' => 'Buka kasir terlebih dahulu.']);
        }

        CashMovement::create([
            'cash_shift_id' => $shift->id,
            'user_id' => auth()->id(),
            'name' => $validated['name'],
            'type' => $validated['type'],
            'amount' => $validated['amount'],
            'note' => $validated['note'] ?? null,
        ]);

        return back()->with('status', 'Mutasi kas berhasil dicatat.');
    }

    public function movementForm(): View
    {
        $shift = $this->currentShift();

        abort_if(! $shift, 404);

        $movements = $shift->cashMovements()
            ->latest('occurred_at')
            ->get();

        return view('kasir.cash-movements', compact('shift', 'movements'));
    }

    public function closeForm(): View
    {
        $shift = $this->currentShift();

        abort_if(! $shift, 404);

        $shift->load(['cashMovements', 'invoices.sellings.product', 'user']);
        $summary = $this->summary($shift);

        return view('kasir.close-shift', compact('shift', 'summary'));
    }

    public function close(Request $request): RedirectResponse
    {
        if (filled(session('cart', []))) {
            return back()->withErrors(['cart' => 'Keranjang masih berisi item. Batalkan atau selesaikan transaksi sebelum tutup kasir.']);
        }

        $this->normalizeMoneyInputs($request, ['closing_balance']);

        $validated = $request->validate([
            'closing_balance' => ['required', 'numeric', 'min:0'],
            'note' => ['nullable', 'string'],
        ]);

        $shift = $this->currentShift();

        abort_if(! $shift, 404);

        $summary = $this->summary($shift);
        $expectedBalance = $summary['expected_cash'];

        $shift->update([
            'closed_at' => now(),
            'closing_balance' => $validated['closing_balance'],
            'expected_balance' => $expectedBalance,
            'difference' => $validated['closing_balance'] - $expectedBalance,
            'status' => 'closed',
            'note' => $validated['note'] ?? $shift->note,
        ]);

        return redirect()->route('kasir.shift.receipt', $shift);
    }

    public function receipt(CashShift $cashShift): View
    {
        $cashShift->load(['cashMovements', 'invoices.sellings.product', 'user']);
        $summary = $this->summary($cashShift);
        $lowStockProducts = Product::where('is_management', true)
            ->whereColumn('stock', '<=', 'minimum_stock')
            ->orderBy('stock')
            ->get();

        return view('kasir.shift-receipt', compact('cashShift', 'summary', 'lowStockProducts'));
    }

    private function currentShift(): ?CashShift
    {
        return CashShift::where('user_id', auth()->id())
            ->where('status', 'open')
            ->latest('opened_at')
            ->first();
    }

    /**
     * @param  array<int, string>  $fields
     */
    private function normalizeMoneyInputs(Request $request, array $fields): void
    {
        foreach ($fields as $field) {
            if ($request->filled($field)) {
                $request->merge([
                    $field => preg_replace('/\D+/', '', (string) $request->input($field)),
                ]);
            }
        }
    }

    private function summary(CashShift $shift): array
    {
        $shift->loadMissing(['cashMovements', 'invoices.sellings.product']);

        $cashSales = $shift->invoices->where('payment_method', 'cash')->sum('total');
        $qrisSales = $shift->invoices->where('payment_method', 'qris')->sum('total');
        $nonCashSales = $shift->invoices->where('payment_method', '!=', 'cash')->sum('total');
        $cashIn = $shift->cashMovements->where('type', 'in')->sum('amount');
        $cashOut = $shift->cashMovements->where('type', 'out')->sum('amount');

        $soldItems = $shift->invoices
            ->flatMap->sellings
            ->groupBy('product_id')
            ->map(function ($sellings) {
                $first = $sellings->first();

                return [
                    'name' => $first->product?->name ?? 'Produk dihapus',
                    'qty' => $sellings->sum('qty'),
                    'subtotal' => $sellings->sum('subtotal'),
                ];
            })
            ->values();

        return [
            'cash_sales' => $cashSales,
            'qris_sales' => $qrisSales,
            'non_cash_sales' => $nonCashSales,
            'cash_in' => $cashIn,
            'cash_out' => $cashOut,
            'gross_sales' => $shift->invoices->sum('total'),
            'expected_cash' => $shift->opening_balance + $cashSales + $cashIn - $cashOut,
            'sold_items' => $soldItems,
        ];
    }
}
