<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Rules\Recaptcha;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;
use App\Services\Firewall;

class AdminAuthController extends Controller
{
    public function showLoginForm()
    {
        return view('admin.login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'g-recaptcha-response' => [new Recaptcha('login')],
        ]);

        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        // Brute-force protection: 5 failed tries per account+IP every 15 minutes,
        // and 20 failed tries per IP per hour across all accounts.
        $accountKey = 'admin-login:' . strtolower($credentials['email']) . '|' . $request->ip();
        $ipKey = 'admin-login-ip:' . $request->ip();

        foreach ([[$accountKey, 5], [$ipKey, 20]] as [$key, $max]) {
            if (RateLimiter::tooManyAttempts($key, $max)) {
                $minutes = (int) ceil(RateLimiter::availableIn($key) / 60);
                app(Firewall::class)->log('blocked', $request->ip(), 'admin login locked out', ['email' => $credentials['email']]);

                return back()->withErrors([
                    'email' => "Too many failed login attempts. Please try again in {$minutes} minute(s).",
                ])->onlyInput('email');
            }
        }

        if (Auth::guard('admin')->attempt($credentials, $request->boolean('remember'))) {
            RateLimiter::clear($accountKey);
            $request->session()->regenerate();

            return redirect()->intended(route('admin.dashboard'));
        }

        RateLimiter::hit($accountKey, 15 * 60);
        RateLimiter::hit($ipKey, 60 * 60);
        app(Firewall::class)->log('failed-login', $request->ip(), 'admin login failed', ['email' => $credentials['email']]);

        return back()->withErrors([
            'email' => 'The provided credentials do not match our records.',
        ])->onlyInput('email');
    }

    public function logout(Request $request)
    {
        Auth::guard('admin')->logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('admin.login');
    }
}
