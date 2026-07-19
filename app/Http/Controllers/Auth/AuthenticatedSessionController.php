<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthenticatedSessionController extends Controller
{
    /**
     * Show login form.
     */
    public function create()
    {
        return view('auth.login');
    }

    /**
     * Handle login request.
     */
    public function store(LoginRequest $request): RedirectResponse
    {
        $request->authenticate();
        $request->session()->regenerate();

        $user = Auth::user();

        // Redirect sesuai role
        switch ($user->role->value ?? $user->role) {
            case 'system_admin':
                return redirect()->route('admin.dashboard');

            case 'admin':
            case 'owner':
                return redirect()->route('owner.dashboard', [
                    'tenant' => $user->tenant_id,
                ]);

            case 'teacher':
                return redirect()->route('teacher.dashboard', [
                    'tenant' => $user->tenant_id,
                ]);

            case 'student':
                return redirect()->route('student.dashboard', [
                    'tenant' => $user->tenant_id,
                ]);

            case 'parent':
                return redirect()->route('parent.dashboard', [
                    'tenant' => $user->tenant_id,
                ]);

            default:
                return redirect()->route('dashboard'); // fallback
        }
    }

    /**
     * Handle logout.
     */
    public function destroy(Request $request): RedirectResponse
    {
        Auth::guard('web')->logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/');
    }
}
