<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Laravel\Socialite\Facades\Socialite;

class SocialLoginController extends Controller
{
    /**
     * Google / Facebook লগইন পেজে পাঠানো।
     * শুধু google আর facebook চলবে — অন্য provider হলে 404।
     */
    public function redirect(string $provider): RedirectResponse
    {
        $this->checkProvider($provider);

        return Socialite::driver($provider)->redirect();
    }

    /**
     * Google / Facebook থেকে ফিরে আসার পর।
     * ওই ইমেইল দিয়ে আগের কাস্টমার খুঁজবে — পেলে লগইন করাবে,
     * না পেলে কোনোভাবেই নতুন অ্যাকাউন্ট বানাবে না,
     * লগইন পেজে "এই নামে কোনো অ্যাকাউন্ট পাওয়া যায়নি" দেখাবে।
     */
    public function callback(Request $request, string $provider): RedirectResponse
    {
        $this->checkProvider($provider);

        try {
            $socialUser = Socialite::driver($provider)->user();
        } catch (\Exception $e) {
            return redirect()->route('login')->with('error', __('auth.social.login_failed'));
        }

        // Facebook অনেক সময় ইমেইল দেয় না — ইমেইল ছাড়া অ্যাকাউন্ট মেলানো যাবে না
        if (! $socialUser->getEmail()) {
            return redirect()->route('login')->with('error', __('auth.social.email_not_provided'));
        }

        $user = User::where('email', $socialUser->getEmail())->first();

        // অ্যাকাউন্ট না থাকলে নতুন অ্যাকাউন্ট বানাবে না
        if (! $user) {
            return redirect()->route('login')->with('error', __('auth.social.account_not_found'));
        }

        Auth::login($user);

        $request->session()->regenerate();

        return redirect()->intended(route('dashboard', absolute: false));
    }

    protected function checkProvider(string $provider): void
    {
        if (! in_array($provider, ['google', 'facebook'], true)) {
            abort(404);
        }
    }
}
