<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class StockController extends Controller
{
    public function index(Request $request): View
    {
        $search = $request->string('search')->toString();
        $status = $request->string('status')->toString();

        $products = Product::with('categories')
            ->when($search, function ($query) use ($search): void {
                $query->where(function ($query) use ($search): void {
                    $query->where('name', 'like', "%{$search}%")
                        ->orWhere('code', 'like', "%{$search}%");
                });
            })
            ->when($status === 'low', function ($query): void {
                $query->whereColumn('stock', '<=', 'minimum_stock')
                    ->where('is_management', true);
            })
            ->when($status === 'inactive', function ($query): void {
                $query->where('is_active', false);
            })
            ->orderBy('name')
            ->get();

        $summary = [
            'products' => Product::count(),
            'low_stock' => Product::whereColumn('stock', '<=', 'minimum_stock')
                ->where('is_management', true)
                ->count(),
            'managed' => Product::where('is_management', true)->count(),
            'inactive' => Product::where('is_active', false)->count(),
        ];

        $categories = Category::where('is_active', true)
            ->orderBy('sequence')
            ->orderBy('name')
            ->get();

        return view('stok.index', compact('products', 'summary', 'search', 'status', 'categories'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'code' => ['required', 'string', 'max:255', 'unique:products,code'],
            'description' => ['nullable', 'string'],
            'buy_price' => ['nullable', 'numeric', 'min:0'],
            'sell_price' => ['required', 'numeric', 'min:0'],
            'stock' => ['required', 'integer', 'min:0'],
            'minimum_stock' => ['required', 'integer', 'min:0'],
            'unit' => ['required', 'string', 'max:50'],
            'apply_pending_stock_deduction' => ['nullable', 'boolean'],
            'categories' => ['nullable', 'array'],
            'categories.*' => ['integer', 'exists:categories,id'],
            'image' => ['nullable', 'image', 'max:2048'],
            'is_management' => ['nullable', 'boolean'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $categoryIds = $validated['categories'] ?? [];
        unset($validated['categories'], $validated['image']);

        $validated['buy_price'] = $validated['buy_price'] ?? 0;
        $validated['is_management'] = $request->boolean('is_management');
        $validated['is_active'] = $request->boolean('is_active');
        $applyPendingDeduction = $request->boolean('apply_pending_stock_deduction');
        unset($validated['apply_pending_stock_deduction']);

        if ($applyPendingDeduction && $product->pending_stock_deduction > 0) {
            $newStock = (int) $validated['stock'];
            $deduction = min($newStock, $product->pending_stock_deduction);
            $validated['stock'] = $newStock - $deduction;
            $validated['pending_stock_deduction'] = $product->pending_stock_deduction - $deduction;
        }

        if ($request->hasFile('image')) {
            $validated['image'] = $request->file('image')->store('products', 'public');
        }

        $product = Product::create($validated);
        $product->categories()->sync($categoryIds);

        return back()->with('status', 'Produk berhasil ditambahkan.');
    }

    public function update(Request $request, Product $product): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'code' => ['required', 'string', 'max:255', Rule::unique('products', 'code')->ignore($product)],
            'description' => ['nullable', 'string'],
            'buy_price' => ['nullable', 'numeric', 'min:0'],
            'sell_price' => ['required', 'numeric', 'min:0'],
            'stock' => ['required', 'integer', 'min:0'],
            'minimum_stock' => ['required', 'integer', 'min:0'],
            'unit' => ['required', 'string', 'max:50'],
            'categories' => ['nullable', 'array'],
            'categories.*' => ['integer', 'exists:categories,id'],
            'image' => ['nullable', 'image', 'max:2048'],
            'is_management' => ['nullable', 'boolean'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $categoryIds = $validated['categories'] ?? [];
        unset($validated['categories'], $validated['image']);

        $validated['buy_price'] = $validated['buy_price'] ?? 0;
        $validated['is_management'] = $request->boolean('is_management');
        $validated['is_active'] = $request->boolean('is_active');

        if ($request->hasFile('image')) {
            if ($product->image) {
                Storage::disk('public')->delete($product->image);
            }

            $validated['image'] = $request->file('image')->store('products', 'public');
        }

        $product->update($validated);
        $product->categories()->sync($categoryIds);

        return back()->with('status', 'Produk berhasil diperbarui.');
    }

    public function destroy(Product $product): RedirectResponse
    {
        if ($product->sellings()->exists()) {
            $product->update(['is_active' => false]);

            return back()->with('status', 'Produk memiliki riwayat transaksi, jadi produk dinonaktifkan.');
        }

        $product->categories()->detach();

        if ($product->image) {
            Storage::disk('public')->delete($product->image);
        }

        $product->delete();

        return back()->with('status', 'Produk berhasil dihapus.');
    }
}
