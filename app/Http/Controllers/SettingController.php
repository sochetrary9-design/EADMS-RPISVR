<?php

namespace App\Http\Controllers;

use App\Models\DocumentLog;
use App\Models\SystemSetting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class SettingController extends Controller
{
    /**
     * Display the settings interface.
     */
    public function index()
    {
        $requireLoginOtp           = SystemSetting::getBool('require_login_otp', false);
        $canManageSecuritySettings = Auth::user()?->role?->role_name === 'admin';
        $loginBgPresets            = SystemSetting::loginBackgroundPresets();
        $resolvedLoginBg           = SystemSetting::resolvedLoginBackground();

        return view('settings.index', compact(
            'requireLoginOtp',
            'canManageSecuritySettings',
            'loginBgPresets',
            'resolvedLoginBg'
        ));
    }

    /**
     * Update password.
     */
    public function updatePassword(Request $request)
    {
        $request->validate([
            'current_password' => 'required',
            'new_password'     => 'required|min:8|confirmed',
        ]);

        $user = Auth::user();

        if (!Hash::check($request->current_password, $user->password)) {
            return back()->with('error', __('Current password is incorrect.'))->with('active_tab', 'security');
        }

        $user->password = Hash::make($request->new_password);
        $user->save();

        return back()->with('success', __('Password updated successfully.'))->with('active_tab', 'security');
    }

    /**
     * Update system-wide security settings (e.g., 6-digit Email OTP verification on login).
     */
    public function updateSecuritySettings(Request $request)
    {
        if (Auth::user()?->role?->role_name !== 'admin') {
            abort(403, __('Only system administrators can change system security settings.'));
        }

        $enabled = $request->boolean('require_login_otp');
        SystemSetting::setValue('require_login_otp', $enabled);

        DocumentLog::record(
            Auth::id(),
            'UPDATE',
            'system_setting',
            null,
            $enabled
                ? 'បានបើកមុខងារផ្ទៀងផ្ទាត់ OTP ៦ ខ្ទង់តាមអ៊ីមែលពេលចូលប្រព័ន្ធ (require_login_otp = true)'
                : 'បានបិទមុខងារផ្ទៀងផ្ទាត់ OTP ៦ ខ្ទង់តាមអ៊ីមែលពេលចូលប្រព័ន្ធ (require_login_otp = false)'
        );

        return back()
            ->with('success', __('Security settings updated successfully.'))
            ->with('active_tab', 'security');
    }

    /**
     * Update global login page background (Admin only).
     */
    public function updateLoginBackground(Request $request)
    {
        if (Auth::user()?->role?->role_name !== 'admin') {
            abort(403, __('Only system administrators can change global login background settings.'));
        }

        $presetKeys = array_keys(SystemSetting::loginBackgroundPresets());

        $validated = $request->validate([
            'login_bg_mode'    => 'required|in:preset,custom',
            'login_bg_preset'  => 'nullable|in:' . implode(',', $presetKeys),
            'background_image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:5120',
        ]);

        $oldCustomPath = SystemSetting::getValue('login_bg_custom_path');

        if ($request->hasFile('background_image')) {
            $storedPath = $request->file('background_image')->store('backgrounds', 'public');

            if ($oldCustomPath && $oldCustomPath !== $storedPath && Storage::disk('public')->exists($oldCustomPath)) {
                Storage::disk('public')->delete($oldCustomPath);
            }

            SystemSetting::setValue('login_bg_mode', 'custom');
            SystemSetting::setValue('login_bg_custom_path', $storedPath);

            DocumentLog::record(
                Auth::id(),
                'UPDATE',
                'system_setting',
                null,
                'បានប្តូរផ្ទៃខាងក្រោយទំព័រចូលប្រព័ន្ធ (Custom Image)'
            );
        } elseif ($validated['login_bg_mode'] === 'custom' && $oldCustomPath && Storage::disk('public')->exists($oldCustomPath)) {
            SystemSetting::setValue('login_bg_mode', 'custom');
        } else {
            $preset = $validated['login_bg_preset'] ?: 'emerald_angkor';
            SystemSetting::setValue('login_bg_mode', 'preset');
            SystemSetting::setValue('login_bg_preset', $preset);

            DocumentLog::record(
                Auth::id(),
                'UPDATE',
                'system_setting',
                null,
                "បានប្តូរផ្ទៃខាងក្រោយទំព័រចូលប្រព័ន្ធ ({$preset})"
            );
        }

        return back()
            ->with('success', __('ផ្ទៃខាងក្រោយទំព័រចូលប្រព័ន្ធត្រូវបានរក្សាទុកដោយជោគជ័យ។'))
            ->with('active_tab', 'appearance');
    }

    /**
     * Reset global login page background back to the default Emerald Angkor Wat preset.
     */
    public function resetLoginBackground()
    {
        if (Auth::user()?->role?->role_name !== 'admin') {
            abort(403, __('Only system administrators can reset global login background settings.'));
        }

        $oldCustomPath = SystemSetting::getValue('login_bg_custom_path');
        if ($oldCustomPath && Storage::disk('public')->exists($oldCustomPath)) {
            Storage::disk('public')->delete($oldCustomPath);
        }

        SystemSetting::setValue('login_bg_mode', 'preset');
        SystemSetting::setValue('login_bg_preset', 'emerald_angkor');
        SystemSetting::setValue('login_bg_custom_path', '');

        DocumentLog::record(
            Auth::id(),
            'UPDATE',
            'system_setting',
            null,
            'បានកំណត់ផ្ទៃខាងក្រោយទំព័រចូលប្រព័ន្ធត្រឡប់ទៅលំនាំដើម (emerald_angkor)'
        );

        return back()
            ->with('success', __('បានកំណត់ផ្ទៃខាងក្រោយត្រឡប់ទៅផ្ទៃអង្គរវត្តលំនាំដើមវិញ។'))
            ->with('active_tab', 'appearance');
    }

    /**
     * Update notification preferences.
     */
    public function updatePreferences(Request $request)
    {
        // For now, we will just mock saving these preferences to session or db.
        // In a full implementation, these would be saved to a `user_settings` table or a JSON column.
        
        $emailAlerts = $request->has('email_alerts');
        $soundEffects = $request->has('sound_effects');

        // Flash message for demo
        return back()->with('success', __('Preferences saved successfully.'));
    }
}
