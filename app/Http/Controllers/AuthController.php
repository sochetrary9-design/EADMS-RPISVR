<?php

namespace App\Http\Controllers;

use App\Mail\LoginOtpMail;
use App\Models\LoginOtp;
use App\Models\SystemSetting;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;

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

        if (!session()->has('locale')) {
            app()->setLocale('km');
        }

        $loginBgPresets = SystemSetting::loginBackgroundPresets();
        $systemLoginBg  = $loginBgPresets['emerald_angkor'];

        return view('auth.login', compact('loginBgPresets', 'systemLoginBg'));
    }

    /**
     * Handle login form submission.
     * Supports DUAL LOGIN (username or email) and optional 6-digit Email OTP verification.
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
        $isEmail    = str_contains($loginInput, '@');

        $user = $isEmail
            ? User::where('email', $loginInput)->first()
            : User::where('username', $loginInput)
                  ->orWhere('email', $loginInput)
                  ->first();

        // ─── Verify Credentials ────────────────────────────────────────
        if ($user && Auth::validate(['email' => $user->email, 'password' => $request->password])) {
            RateLimiter::clear($throttleKey);

            if (!$this->requiresEmailOtp($user)) {
                Auth::login($user, $request->boolean('remember'));
                $request->session()->regenerate();

                $user->update([
                    'last_login_at' => now(),
                    'last_login_ip' => $request->ip(),
                ]);

                return redirect()->intended(route('dashboard'));
            }

            // Hold login in pending OTP session until 6-digit email verification succeeds
            $request->session()->regenerate();
            $request->session()->put([
                'otp_pending_user_id'    => $user->user_id,
                'otp_pending_remember'   => $request->boolean('remember'),
                'otp_pending_started_at' => now()->timestamp,
            ]);

            $this->issueAndSendOtp($user, $request->ip());

            return redirect()->route('login.otp.show');
        }

        // ─── Failed ────────────────────────────────────────────────────
        RateLimiter::hit($throttleKey, 60);

        return back()->withErrors([
            'login' => 'Username/Email ឬ លេខសម្ងាត់មិនត្រឹមត្រូវ។',
        ])->withInput($request->only('login'));
    }

    /**
     * Show the 6-digit Email OTP verification form.
     */
    public function showOtpForm(Request $request)
    {
        if (Auth::check()) {
            return redirect()->route('dashboard');
        }

        $user = $this->pendingOtpUser($request);
        if (!$user) {
            return redirect()->route('login');
        }

        return view('auth.verify-otp', [
            'user'        => $user,
            'maskedEmail' => $user->maskedEmail(),
        ]);
    }

    /**
     * Verify the submitted 6-digit OTP code and finalize authentication.
     */
    public function verifyOtp(Request $request)
    {
        $user = $this->pendingOtpUser($request);
        if (!$user) {
            return redirect()->route('login')->withErrors([
                'login' => 'សម័យផ្ទៀងផ្ទាត់ OTP បានផុតកំណត់។ សូមចូលប្រព័ន្ធម្តងទៀត។',
            ]);
        }

        $request->validate([
            'otp' => ['required', 'digits:6'],
        ], [
            'otp.required' => 'សូមបញ្ចូលលេខកូដ OTP ៦ ខ្ទង់។',
            'otp.digits'   => 'លេខកូដ OTP ត្រូវតែជាលេខ ៦ ខ្ទង់។',
        ]);

        $otpRecord = LoginOtp::where('user_id', $user->user_id)
            ->whereNull('used_at')
            ->latest('id')
            ->first();

        if (!$otpRecord || $otpRecord->isExpired()) {
            return back()->withErrors([
                'otp' => 'លេខកូដ OTP បានផុតកំណត់ ឬមិនត្រឹមត្រូវ។ សូមចុច «ផ្ញើលេខកូដម្តងទៀត»។',
            ]);
        }

        if ($otpRecord->attempts >= 5) {
            $otpRecord->update(['used_at' => now()]);

            return back()->withErrors([
                'otp' => 'អ្នកបានបញ្ចូលខុសលើសចំនួនកំណត់។ សូមចុច «ផ្ញើលេខកូដម្តងទៀត»។',
            ]);
        }

        if (!Hash::check((string) $request->otp, $otpRecord->code_hash)) {
            $otpRecord->increment('attempts');

            return back()->withErrors([
                'otp' => 'លេខកូដ OTP មិនត្រឹមត្រូវទេ។ សូមពិនិត្យអ៊ីមែលរបស់អ្នកម្តងទៀត។',
            ]);
        }

        $otpRecord->update(['used_at' => now()]);
        $remember = (bool) $request->session()->pull('otp_pending_remember', false);
        $this->clearOtpSession($request);

        Auth::login($user, $remember);
        $request->session()->regenerate();

        $user->update([
            'last_login_at' => now(),
            'last_login_ip' => $request->ip(),
        ]);

        return redirect()->intended(route('dashboard'));
    }

    /**
     * Resend a fresh 6-digit OTP to the pending user's personal email.
     */
    public function resendOtp(Request $request)
    {
        $user = $this->pendingOtpUser($request);
        if (!$user) {
            return redirect()->route('login');
        }

        $resendKey = 'otp-resend|' . $user->user_id . '|' . $request->ip();
        if (RateLimiter::tooManyAttempts($resendKey, 1)) {
            $seconds = RateLimiter::availableIn($resendKey);

            return back()->withErrors([
                'otp' => "សូមរង់ចាំ {$seconds} វិនាទី មុនពេលផ្ញើលេខកូដថ្មីម្តងទៀត។",
            ]);
        }

        RateLimiter::hit($resendKey, 30);
        $this->issueAndSendOtp($user, $request->ip());

        return back()->with('success', 'លេខកូដ OTP ៦ ខ្ទង់ថ្មីត្រូវបានផ្ញើទៅកាន់អ៊ីមែលរបស់អ្នករួចរាល់។');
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

    /**
     * Determine whether Email OTP verification is required for this login attempt.
     */
    private function requiresEmailOtp(User $user): bool
    {
        if (!SystemSetting::getBool('require_login_otp', false)) {
            return false;
        }

        return !$user->hasPlaceholderEmail();
    }

    /**
     * Generate a 6-digit OTP expiring in 5 minutes and email it to the user.
     */
    private function issueAndSendOtp(User $user, ?string $ipAddress = null): string
    {
        LoginOtp::where('user_id', $user->user_id)
            ->whereNull('used_at')
            ->update(['used_at' => now()]);

        $otpCode = str_pad((string) random_int(0, 999999), 6, '0', STR_PAD_LEFT);

        LoginOtp::create([
            'user_id'    => $user->user_id,
            'code_hash'  => Hash::make($otpCode),
            'expires_at' => now()->addMinutes(5),
            'attempts'   => 0,
            'ip_address' => $ipAddress,
        ]);

        Mail::to($user->email)->send(new LoginOtpMail($user, $otpCode, 5));

        return $otpCode;
    }

    private function pendingOtpUser(Request $request): ?User
    {
        $userId = $request->session()->get('otp_pending_user_id');
        if (!$userId) {
            return null;
        }

        // Discard pending OTP session if older than 15 minutes
        $startedAt = (int) $request->session()->get('otp_pending_started_at', 0);
        if ($startedAt > 0 && (now()->timestamp - $startedAt) > 900) {
            $this->clearOtpSession($request);
            return null;
        }

        $user = User::find($userId);
        if (!$user) {
            $this->clearOtpSession($request);
        }

        return $user;
    }

    private function clearOtpSession(Request $request): void
    {
        $request->session()->forget([
            'otp_pending_user_id',
            'otp_pending_remember',
            'otp_pending_started_at',
        ]);
    }
}
