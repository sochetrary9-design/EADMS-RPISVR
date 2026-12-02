<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use App\Models\User;

class AuthController extends Controller
{
    /**
     * Show the login form.
     */
    public function showLogin()
    {
        if (Auth::check()) {
            return redirect()->route('dashboard');
        }

        return view('auth.login');
    }

    /**
     * Handle login form submission.
     * Supports DUAL LOGIN: user can enter username OR email in the same field.
     */
    public function login(Request $request)
    {
        $request->validate([
            'login'    => 'required|string|max:150',
            'password' => 'required|string',
        ], [
            'login.required'    => 'សូមបញ្ចូល Username ឬ អ៊ីមែល។',
            'password.required' => 'សូមបញ្ចូលលេខសម្ងាត់។',
        ]);

        // ─── Rate Limiting ─────────────────────────────────────────────
        $throttleKey = Str::lower($request->login) . '|' . $request->ip();

        if (RateLimiter::tooManyAttempts($throttleKey, 5)) {
            $seconds = RateLimiter::availableIn($throttleKey);
            return back()->withErrors([
                'login' => "ព្យាយាមចូលច្រើនពេក។ សូមព្យាយាម​ម្ដងទៀតក្នុង {$seconds} វិនាទី។",
            ])->withInput($request->only('login'));
        }

        // ─── Dual Login: Resolve user by username OR email ─────────────
        $loginInput = $request->login;

        // Determine if it looks like an email address
        $isEmail = str_contains($loginInput, '@');

        $user = $isEmail
            ? User::where('email', $loginInput)->first()
            : User::where('username', $loginInput)
                  ->orWhere('email', $loginInput)  // fallback: also check email even without @
                  ->first();

        // ─── Attempt Authentication ────────────────────────────────────
        if ($user && Auth::attempt(['email' => $user->email, 'password' => $request->password], $request->boolean('remember'))) {
            $request->session()->regenerate();
            RateLimiter::clear($throttleKey);

            // Update last login metadata
            $user->update([
                'last_login_at' => now(),
                'last_login_ip' => $request->ip(),
            ]);

            return redirect()->intended(route('dashboard'));
        }

        // ─── Failed ────────────────────────────────────────────────────
        RateLimiter::hit($throttleKey, 60);

        return back()->withErrors([
            'login' => 'Username/Email ឬ លេខសម្ងាត់មិនត្រឹមត្រូវ។',
        ])->withInput($request->only('login'));
    }

    /**
     * Logout the user.
     */
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')
            ->with('success', 'អ្នកបានចាកចេញពីប្រព័ន្ធដោយជោគជ័យ។');
    }
}
