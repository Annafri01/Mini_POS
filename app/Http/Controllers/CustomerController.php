<?php

namespace App\Http\Controllers;

use App\Models\ClientData;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class CustomerController extends Controller
{
    public function index(Request $request): View
    {
        $search = $request->string('search')->toString();
        $status = $request->string('status')->toString();

        $customers = ClientData::withCount('invoices')
            ->when($search, function ($query) use ($search): void {
                $query->where(function ($query) use ($search): void {
                    $query->where('name', 'like', "%{$search}%")
                        ->orWhere('phone', 'like', "%{$search}%");
                });
            })
            ->when($status === 'inactive', function ($query): void {
                $query->where('is_active', false);
            })
            ->when($status === 'active', function ($query): void {
                $query->where('is_active', true);
            })
            ->orderBy('name')
            ->get();

        $summary = [
            'customers' => ClientData::count(),
            'active' => ClientData::where('is_active', true)->count(),
            'inactive' => ClientData::where('is_active', false)->count(),
            'points' => ClientData::sum('point'),
        ];

        return view('pelanggan.index', compact('customers', 'summary', 'search', 'status'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'phone' => ['nullable', 'string', 'max:50', 'unique:client_datas,phone'],
            'address' => ['nullable', 'string'],
            'point' => ['nullable', 'integer', 'min:0'],
            'birthday_date' => ['nullable', 'date'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $validated['point'] = $validated['point'] ?? 0;
        $validated['is_active'] = $request->boolean('is_active');

        ClientData::create($validated);

        return back()->with('status', 'Data member berhasil ditambahkan.');
    }

    public function update(Request $request, ClientData $customer): RedirectResponse
    {
        if (Auth::user()->role != 'admin'){
            return back()->with('accessDenied','Kamu tidak punya hak akses untuk melakukan perubahan data member');
        }
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'phone' => ['nullable', 'string', 'max:50', Rule::unique('client_datas', 'phone')->ignore($customer)],
            'address' => ['nullable', 'string'],
            'point' => ['nullable', 'integer', 'min:0'],
            'birthday_date' => ['nullable', 'date'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $validated['point'] = $validated['point'] ?? 0;
        $validated['is_active'] = $request->boolean('is_active');

        $customer->update($validated);

        return back()->with('status', 'Data member berhasil diperbarui.');
    }

    public function destroy(ClientData $customer): RedirectResponse
    {
        if (Auth::user()->role != 'admin'){
            return back()->with('accessDenied','Kamu tidak punya hak akses untuk melakukan perubahan data member');
        }
        if ($customer->invoices()->exists()) {
            $customer->update(['is_active' => false]);

            return back()->with('status', 'Pelanggan memiliki riwayat transaksi, jadi member dinonaktifkan.');
        }

        $customer->delete();

        return back()->with('status', 'Data member berhasil dihapus.');
    }
}
