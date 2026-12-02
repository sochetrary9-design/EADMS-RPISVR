<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;

class LanguageController extends Controller
{
    /**
     * Switch the application language.
     *
     * @param string $locale
     * @return \Illuminate\Http\RedirectResponse
     */
    public function switchLang($locale)
    {
        // Allowed locales
        if (in_array($locale, ['km', 'en'])) {
            Session::put('locale', $locale);
        }
        
        return redirect()->back();
    }
}
