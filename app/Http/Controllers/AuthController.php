<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Role;
use App\Models\Organisation;
use App\Models\AuditLog;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Illuminate\Validation\Rules\Password;

class AuthController extends Controller
{
    // ─── Show Login Form ────────────────────────────────────────────────────────

    public function showLogin(): View
    {
        return view('auth.login');
    }

    // ─── Handle Login POST ──────────────────────────────────────────────────────

    public function login(Request $request): RedirectResponse
    {
        $request->validate([
            'email'    => 'required|email|max:255',
            'password' => 'required|string',
        ]);

        $throttleKey = Str::lower($request->input('email')) . '|' . $request->ip();

        if (RateLimiter::tooManyAttempts($throttleKey, 5)) {
            $seconds = RateLimiter::availableIn($throttleKey);
            return back()->withErrors([
                'email' => "Too many login attempts. Please try again in {$seconds} seconds.",
            ])->withInput($request->only('email'));
        }

        if (! Auth::attempt($request->only('email', 'password'), $request->boolean('remember'))) {
            RateLimiter::hit($throttleKey, 300); // 5 minute lockout
            return back()->withErrors([
                'email' => 'These credentials do not match our records.',
            ])->withInput($request->only('email'));
        }

        RateLimiter::clear($throttleKey);
        $request->session()->regenerate();

        $user = Auth::user();

        // Update last login timestamp
        $user->update(['last_login_at' => now()]);

        // Log the login
        AuditLog::create([
            'user_id'    => $user->id,
            'action'     => 'user.login',
            'auditable_type' => 'User',
            'auditable_id'   => $user->id,
            'new_values'     => json_encode(['ip' => $request->ip(), 'user_agent' => $request->userAgent()]),
            'ip_address'     => $request->ip(),
            'user_agent'     => $request->userAgent(),
        ]);

        // Route based on role
        if ($user->isStaff()) {
            return redirect()->intended(route('staff.dashboard'));
        }

        return redirect()->intended(route('portal.dashboard'));
    }

    // ─── Show Registration Form ─────────────────────────────────────────────────

    public function showRegister(): View
    {
        return view('auth.register');
    }

    // ─── Handle Registration POST ───────────────────────────────────────────────

    public function register(Request $request): RedirectResponse
    {
        $request->validate([
            'name'                  => 'required|string|max:255',
            'email'                 => 'required|email|max:255|unique:users,email',
            'phone'                 => 'required|string|max:50',
            'password'              => ['required', 'confirmed', Password::min(8)->mixedCase()->numbers()],
            'terms'                 => 'accepted',
        ]);

        $user = User::create([
            'name'      => $request->name,
            'email'     => $request->email,
            'phone'     => $request->phone,
            'password'  => Hash::make($request->password),
            'is_staff'  => false,
            'status'    => 'active',
        ]);

        // Assign applicant_admin role by default
        $role = Role::where('slug', 'applicant_admin')->first();
        if ($role) {
            $user->roles()->attach($role);
        }

        AuditLog::create([
            'user_id'        => $user->id,
            'action'         => 'user.registered',
            'auditable_type' => 'User',
            'auditable_id'   => $user->id,
            'new_values'     => json_encode(['email' => $user->email, 'ip' => $request->ip()]),
            'ip_address'     => $request->ip(),
            'user_agent'     => $request->userAgent(),
        ]);

        Auth::login($user);
        $request->session()->regenerate();

        // After registration, prompt to create/join an organisation
        return redirect()->route('portal.org.create')
            ->with('info', 'Welcome to PIPRA! Please complete your organisation profile to submit applications.');
    }

    // ─── Logout ─────────────────────────────────────────────────────────────────

    public function logout(Request $request): RedirectResponse
    {
        $userId = Auth::id();

        AuditLog::create([
            'user_id'        => $userId,
            'action'         => 'user.logout',
            'auditable_type' => 'User',
            'auditable_id'   => $userId,
            'ip_address'     => $request->ip(),
            'user_agent'     => $request->userAgent(),
        ]);

        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')->with('success', 'You have been signed out securely.');
    }
}
