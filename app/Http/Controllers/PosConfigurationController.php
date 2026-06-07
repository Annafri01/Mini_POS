<?php

namespace App\Http\Controllers;

use App\Models\PaymentMethod;
use App\Models\PosSetting;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class PosConfigurationController extends Controller
{
    public function index(): View
    {
        $settings = PosSetting::query()->pluck('value', 'key');
        $paymentMethods = PaymentMethod::query()
            ->orderBy('sequence')
            ->orderBy('name')
            ->get();

        return view('pos-config.index', compact('settings', 'paymentMethods'));
    }

    public function update(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'point_reward_percent' => ['required', 'numeric', 'min:0', 'max:100'],
            'point_value' => ['required', 'integer', 'min:1'],
            'methods' => ['nullable', 'array'],
            'methods.*.name' => ['required', 'string', 'max:255'],
            'methods.*.code' => ['required', 'string', 'max:50'],
            'methods.*.sequence' => ['nullable', 'integer', 'min:0'],
            'methods.*.is_cash' => ['nullable', 'boolean'],
            'methods.*.is_active' => ['nullable', 'boolean'],
            'new_method.name' => ['nullable', 'string', 'max:255', 'required_with:new_method.code'],
            'new_method.code' => ['nullable', 'string', 'max:50', 'required_with:new_method.name', Rule::unique('payment_methods', 'code')],
        ]);

        PosSetting::query()->updateOrCreate(
            ['key' => 'point_reward_percent'],
            ['label' => 'Persentase Poin Reward', 'value' => (string) $validated['point_reward_percent'], 'type' => 'number']
        );

        PosSetting::query()->updateOrCreate(
            ['key' => 'point_value'],
            ['label' => 'Nilai Rupiah per 1 Poin', 'value' => (string) $validated['point_value'], 'type' => 'number']
        );

        foreach ($validated['methods'] ?? [] as $methodId => $method) {
            $paymentMethod = PaymentMethod::find($methodId);

            if (! $paymentMethod) {
                continue;
            }

            $paymentMethod->update([
                'name' => $method['name'],
                'code' => $method['code'],
                'sequence' => $method['sequence'] ?? 0,
                'is_cash' => (bool) ($method['is_cash'] ?? false),
                'is_active' => (bool) ($method['is_active'] ?? false),
            ]);
        }

        if (filled($request->input('new_method.name')) && filled($request->input('new_method.code'))) {
            PaymentMethod::create([
                'name' => $request->input('new_method.name'),
                'code' => str($request->input('new_method.code'))->slug('_')->toString(),
                'sequence' => (int) $request->input('new_method.sequence', 0),
                'is_cash' => $request->boolean('new_method.is_cash'),
                'is_active' => $request->boolean('new_method.is_active', true),
            ]);
        }

        return back()->with('status', 'Konfigurasi POS berhasil diperbarui.');
    }
}
