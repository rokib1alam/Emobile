<?php

namespace App\Http\Controllers\Front;

use App\Http\Controllers\Controller;
use App\Http\Middleware\SetLocale;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

/** হেডারের ভাষা সিলেক্টর থেকে ভাষা বদলানো */
class LanguageController extends Controller
{
    public function switch(Request $request, string $locale): RedirectResponse
    {
        if (in_array($locale, SetLocale::$locales, true)) {
            $request->session()->put('locale', $locale);
        }

        return redirect()->back();
    }
}
