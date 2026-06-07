<?php

namespace App\Http\Controllers;

use App\Models\CashShift;
use App\Models\Category;
use App\Models\ClientData;
use App\Models\Invoice;
use App\Models\PaymentMethod;
use App\Models\PosSetting;
use App\Models\Product;
use App\Models\Selling;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class KasirController extends Controller
{
    public function index()
    {
        $openShift = CashShift::where('user_id', auth()->id())
            ->where('status', 'open')
            ->latest('opened_at')
            ->first();
        $isAdmin = auth()->user()->role === 'admin';

        $products = Product::with('categories')
            ->where('is_active', true)
            ->orderBy('name')
            ->get();

        $categories = Category::where('is_active', true)
            ->orderBy('sequence')
            ->orderBy('name')
            ->get();
        $cart = session('cart', []);

        return view('kasir.index', compact('products', 'categories', 'openShift', 'isAdmin', 'cart'));
    }

    // Simpan keranjang ke session
    public function saveCart(Request $request)
    {
        session(['cart' => $request->cart]);

        return response()->json(['success' => true]);
    }

    // Halaman Pembayaran Terpisah
    public function pembayaran()
    {
        $cart = session('cart', []);
        $total = collect($cart)->sum(fn ($item) => $item['sell_price'] * $item['qty']);

        $clients = ClientData::where('is_active', true)
            ->select('id', 'name', 'phone', 'point')
            ->orderBy('name')
            ->get();

        $paymentMethods = PaymentMethod::where('is_active', true)
            ->orderBy('sequence')
            ->orderBy('name')
            ->get();

        $pointValue = (int) PosSetting::value('point_value', 100);
        $pointRewardPercent = (float) PosSetting::value('point_reward_percent', 10);

        return view('kasir.pembayaran', compact('cart', 'total', 'clients', 'paymentMethods', 'pointValue', 'pointRewardPercent'));
    }

    // Simpan Transaksi
    public function store(Request $request)
    {
        $cart = session('cart', []);

        if (empty($cart)) {
            return back()->withErrors(['cart' => 'Keranjang kosong.']);
        }

        $validated = $request->validate([
            'client_data_id' => ['nullable', 'exists:client_datas,id'],
            'payment_method' => ['required', 'exists:payment_methods,code'],
            'amount_received' => ['nullable', 'numeric', 'min:0'],
            'points_used' => ['nullable', 'integer', 'min:0'],
            'note' => ['nullable', 'string'],
        ]);

        $subtotal = collect($cart)->sum(fn ($item) => $item['sell_price'] * $item['qty']);
        $openShift = CashShift::where('user_id', auth()->id())
            ->where('status', 'open')
            ->latest('opened_at')
            ->first();

        if (! $openShift) {
            return back()->withErrors(['cash_shift' => 'Kasir harus dibuka terlebih dahulu sebelum menyimpan transaksi.']);
        }

        $pointValue = (int) PosSetting::value('point_value', 100);
        $rewardPercent = (float) PosSetting::value('point_reward_percent', 10);
        $paymentMethod = PaymentMethod::where('code', $validated['payment_method'])
            ->where('is_active', true)
            ->firstOrFail();

        DB::beginTransaction();

        try {
            $client = filled($validated['client_data_id'] ?? null)
                ? ClientData::lockForUpdate()->find($validated['client_data_id'])
                : null;

            $pointsUsed = 0;
            $pointDeduction = 0;

            if ($client) {
                $requestedPoints = (int) ($validated['points_used'] ?? 0);
                $maxUsablePoints = min($client->point, (int) floor($subtotal / $pointValue));
                $pointsUsed = min($requestedPoints, $maxUsablePoints);
                $pointDeduction = $pointsUsed * $pointValue;
            }

            $total = max(0, $subtotal - $pointDeduction);
            $amountReceived = $paymentMethod->is_cash
                ? (float) ($validated['amount_received'] ?? 0)
                : $total;

            if ($amountReceived < $total) {
                DB::rollBack();

                return back()
                    ->withErrors(['amount_received' => 'Uang yang diterima belum mencukupi total pembayaran.'])
                    ->withInput();
            }

            if ($client && $pointsUsed > 0) {
                $client->decrement('point', $pointsUsed);
            }

            $pointEarned = 0;

            if ($client && $pointsUsed === 0 && $total > 0) {
                $rewardValue = $total * ($rewardPercent / 100);
                $pointEarned = (int) floor($rewardValue / $pointValue);
                $client->increment('point', $pointEarned);
            }

            $invoice = Invoice::create([
                'no_invoice' => 'INV-'.date('Ymd').'-'.str_pad(Invoice::count() + 1, 4, '0', STR_PAD_LEFT),
                'user_id' => Auth::id(),
                'client_data_id' => $client?->id,
                'cash_shift_id' => $openShift->id,
                'subtotal' => $subtotal,
                'discount' => 0,
                'point_deduction' => $pointDeduction,
                'point_earned' => $pointEarned,
                'total' => $total,
                'amount_received' => $amountReceived,
                'change' => max(0, $amountReceived - $total),
                'payment_method' => $paymentMethod->code,
                'note' => $validated['note'] ?? null,
            ]);

            foreach ($cart as $item) {
                Selling::create([
                    'invoice_id' => $invoice->id,
                    'product_id' => $item['id'],
                    'qty' => $item['qty'],
                    'selling_price' => $item['sell_price'],
                    'subtotal' => $item['sell_price'] * $item['qty'],
                ]);

                $product = Product::find($item['id']);
                if ($product && $product->is_management) {
                    $qty = (int) $item['qty'];
                    $stock = max(0, (int) $product->stock);
                    $deductedFromStock = min($stock, $qty);
                    $pendingDeduction = max(0, $qty - $deductedFromStock);

                    if ($deductedFromStock > 0) {
                        $product->decrement('stock', $deductedFromStock);
                    }

                    if ($pendingDeduction > 0) {
                        $product->increment('pending_stock_deduction', $pendingDeduction);
                    }
                }
            }

            DB::commit();
            session()->forget('cart');

            return redirect()->route('kasir.invoice', $invoice);
        } catch (\Exception $e) {
            DB::rollBack();

            return back()
                ->withErrors(['transaction' => 'Gagal menyimpan transaksi: '.$e->getMessage()])
                ->withInput();
        }
    }

    public function invoice(Invoice $invoice)
    {
        $invoice->load(['clientData', 'user', 'sellings.product']);

        return view('kasir.invoice', compact('invoice'));
    }

    // Halaman kasir kategori
    public function kategori()
    {
        $openShift = CashShift::where('user_id', auth()->id())
            ->where('status', 'open')
            ->latest('opened_at')
            ->first();
        $isAdmin = auth()->user()->role === 'admin';

        $categories = Category::with(['products' => function ($query) {
            $query->where('is_active', true)
                ->orderBy('name');
        }])
            ->where('is_active', true)
            ->orderBy('sequence')
            ->orderBy('name')
            ->get();

        $products = Product::with('categories')
            ->where('is_active', true)
            ->orderBy('name')
            ->get();
        $cart = session('cart', []);

        return view('kasir.categories', compact('categories', 'products', 'openShift', 'isAdmin', 'cart'));
    }

    // Halaman kasir riwayat
    public function riwayat(Request $request)
    {
        $filterDate = $request->date('date');
        $openShift = CashShift::where('user_id', auth()->id())
            ->where('status', 'open')
            ->latest('opened_at')
            ->first();
        $shiftCashIn = $openShift?->cashMovements()->where('type', 'in')->sum('amount') ?? 0;
        $shiftCashOut = $openShift?->cashMovements()->where('type', 'out')->sum('amount') ?? 0;

        $riwayatQuery = Invoice::with([
            'clientData',
            'user',
            'sellings.product',
        ])
            ->where('user_id', auth()->id())
            ->when($filterDate, function ($query) use ($filterDate) {
                $query->whereDate('transaction_date', $filterDate);
            })
            ->when(! $filterDate && $openShift, function ($query) use ($openShift) {
                $query->where('cash_shift_id', $openShift->id);
            })
            ->when(! $filterDate && ! $openShift && auth()->user()->role !== 'admin', function ($query) {
                $query->whereDate('transaction_date', today());
            });

        $filteredTotal = (clone $riwayatQuery)->sum('total');

        $riwayat = $riwayatQuery
            ->orderBy('transaction_date', 'desc')
            ->paginate(15)
            ->withQueryString();

        if ($filterDate == null) {
            $filterDate = now();
        }

        return view('kasir.riwayat', compact('riwayat', 'openShift', 'shiftCashIn', 'shiftCashOut', 'filterDate', 'filteredTotal'));
    }

    // Halaman kasir pengaturan
    public function pengaturan()
    {
        $isAdmin = auth()->user()->role == 'admin';

        return view('kasir.pengaturan', compact('isAdmin'));
    }
}
