<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class AuthenticatedSessionController extends Controller
{
    /**
     * Display the login view.
     */
    public function create(Request $request): Response|RedirectResponse
    {
        if ($request->user()) {
            return redirect()->route('kasir.index');
        }

        // Ambil semua user yang aktif (kecuali super admin jika ada)
        $users = User::select('id', 'name')
            ->where('is_active', true)   // tambahkan kolom ini nanti jika perlu
            ->orderBy('name')
            ->get();

        return response()
            ->view('auth.login', compact('users'))
            ->header('Cache-Control', 'no-store, no-cache, must-revalidate, max-age=0')
            ->header('Pragma', 'no-cache')
            ->header('Expires', 'Fri, 01 Jan 1990 00:00:00 GMT');
    }

    /**
     * Handle an incoming authentication request.
     */
    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'user_id' => ['required', Rule::exists('users', 'id')->where('is_active', true)],
            'pin' => ['required', 'string', 'digits_between:4,6'],
        ]);

        $user = User::findOrFail($request->user_id);

        // Cek PIN
        if (! Hash::check($request->pin, $user->pin)) {
            throw ValidationException::withMessages([
                'pin' => 'PIN yang Anda masukkan salah.',
            ]);
        }

        Auth::login($user, $request->boolean('remember'));

        $request->session()->regenerate();

        return redirect()->intended(route('kasir.index', absolute: false));
    }

    /**
     * Destroy an authenticated session.
     */
    public function destroy(Request $request): RedirectResponse
    {
        Auth::guard('web')->logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        return redirect('/');
    }
}
