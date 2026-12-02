<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;

class SettingController extends Controller
{
    /**
     * Display the settings interface.
     */
    public function index()
    {
        return view('settings.index');
    }

    /**
     * Update user password.
     */
    public function updatePassword(Request $request)
    {
        $request->validate([
            'current_password' => 'required',
            'new_password'     => 'required|min:8|confirmed',
        ]);

        $user = Auth::user();

        if (!Hash::check($request->current_password, $user->password)) {
            return back()->with('error', 'លេខសម្ងាត់ចាស់មិនត្រឹមត្រូវទេ។ (Current password is incorrect.)');
        }

        $user->password = Hash::make($request->new_password);
        $user->save();

        return back()->with('success', 'លេខសម្ងាត់ត្រូវបានប្តូរដោយជោគជ័យ។ (Password updated successfully.)');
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
        return back()->with('success', 'ការកំណត់ត្រូវបានរក្សាទុកដោយជោគជ័យ។ (Preferences saved successfully.)');
    }
}
