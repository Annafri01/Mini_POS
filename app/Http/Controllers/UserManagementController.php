<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class UserManagementController extends Controller
{
    public function index(Request $request): View
    {
        $search = $request->string('search')->toString();
        $role = $request->string('role')->toString();
        $status = $request->string('status')->toString();

        $users = User::withCount('invoices')
            ->when($search, function ($query) use ($search): void {
                $query->where(function ($query) use ($search): void {
                    $query->where('name', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%")
                        ->orWhere('phone', 'like', "%{$search}%");
                });
            })
            ->when($role, function ($query) use ($role): void {
                $query->where('role', $role);
            })
            ->when($status === 'active', function ($query): void {
                $query->where('is_active', true);
            })
            ->when($status === 'inactive', function ($query): void {
                $query->where('is_active', false);
            })
            ->orderBy('name')
            ->get();

        $summary = [
            'users' => User::count(),
            'admins' => User::where('role', 'admin')->count(),
            'cashiers' => User::where('role', 'user')->count(),
            'inactive' => User::where('is_active', false)->count(),
        ];

        return view('pengguna.index', compact('users', 'summary', 'search', 'role', 'status'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'phone' => ['nullable', 'string', 'max:50'],
            'pin' => ['required', 'string', 'digits_between:4,6'],
            'role' => ['required', Rule::in(['admin', 'user'])],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $validated['pin'] = Hash::make($validated['pin']);
        $validated['is_active'] = $request->boolean('is_active');

        User::create($validated);

        return back()->with('status', 'Pengguna berhasil ditambahkan.');
    }

    public function update(Request $request, User $user): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', Rule::unique('users', 'email')->ignore($user)],
            'phone' => ['nullable', 'string', 'max:50'],
            'pin' => ['nullable', 'string', 'digits_between:4,6'],
            'role' => ['required', Rule::in(['admin', 'user'])],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $adminCount = User::where('role', 'admin')->count();

        if (
            $user->role === 'admin' &&
            $request->role !== 'admin' &&
            $adminCount <= 1
        ) {
            return back()->withErrors([
                'role' => 'Minimal harus ada 1 admin dalam sistem.'
            ]);
        }

        if ($request->filled('pin')) {
            $validated['pin'] = Hash::make($validated['pin']);
        } else {
            unset($validated['pin']);
        }

        $validated['is_active'] = $request->boolean('is_active');

        if ($user->is(auth()->user())) {
            $validated['is_active'] = true;
        }

        $user->update($validated);

        return back()->with('status', 'Pengguna berhasil diperbarui.');
    }

    public function destroy(User $user): RedirectResponse
    {
        if ($user->is(auth()->user()) || $user->invoices()->exists() || $user->cashShifts()->exists()) {
            $user->update(['is_active' => false]);

            return back()->with('status', 'Pengguna memiliki sesi/riwayat penting, jadi pengguna dinonaktifkan.');
        }

        $user->delete();

        return back()->with('status', 'Pengguna berhasil dihapus.');
    }
}
