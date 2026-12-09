<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;
use Symfony\Component\HttpFoundation\Response;

/**
 * সাইটের ভাষা ঠিক করা — সেশনে যা আছে সেটাই আগে,
 * না থাকলে ব্রাউজারের ভাষা (Accept-Language) দেখে অটো ঠিক হবে।
 * দেশ অনুযায়ী: বাংলাদেশ থেকে এলে bn, US থেকে এলে en — কোনো পেইড সার্ভিস নয়।
 */
class SetLocale
{
    /** চালু ভাষাগুলো — config/app.php-র available_locales-এর সাথে মিল থাকবে */
    public static array $locales = ['en', 'bn', 'fr', 'zh', 'hi'];

    public function handle(Request $request, Closure $next): Response
    {
        $locale = $request->session()->get('locale');

        if (! $locale || ! in_array($locale, self::$locales, true)) {
            $locale = $this->detectFromBrowser($request->header('Accept-Language', ''));
        }

        App::setLocale($locale);
        $request->session()->put('locale', $locale);

        return $next($request);
    }

    /**
     * Accept-Language হেডার থেকে ভাষা বের করা।
     * যেমন: bn-BD, en-US, fr-FR, zh-CN, hi-IN — প্রথম অংশটাই ভাষার কোড।
     */
    protected function detectFromBrowser(string $header): string
    {
        if (preg_match_all('/([a-z]{2})(?:-[A-Z]{2})?/i', $header, $matches)) {
            foreach ($matches[1] as $code) {
                $code = strtolower($code);
                if (in_array($code, self::$locales, true)) {
                    return $code;
                }
            }
        }

        return config('app.locale', 'en');
    }
}
