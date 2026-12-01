<?php

namespace App\Http\Controllers;

use App\Models\FinalProjectUser;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class FinalProjectAuthController extends Controller
{
    public function showLogin(): View
    {
        return view('final-project.auth.login');
    }

    public function login(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'username' => ['required', 'string'],
            'password' => ['required', 'string'],
        ]);
        $throttleKey = Str::transliterate('final-project|'.Str::lower($credentials['username']).'|'.$request->ip());

        if (RateLimiter::tooManyAttempts($throttleKey, 5)) {
            throw ValidationException::withMessages([
                'username' => sprintf(
                    'Too many login attempts. Please try again in %d seconds.',
                    RateLimiter::availableIn($throttleKey),
                ),
            ]);
        }

        if (! Auth::guard('final_project')->attempt($credentials, $request->boolean('remember'))) {
            RateLimiter::hit($throttleKey, 60);

            return back()->withErrors(['username' => 'These credentials do not match our records.'])
                ->onlyInput('username');
        }

        RateLimiter::clear($throttleKey);
        $request->session()->regenerate();

        return redirect()->intended(route('final-project.home'));
    }

    public function showRegister(): View
    {
        return view('final-project.auth.register');
    }

    public function register(Request $request): RedirectResponse
    {
        $expectedCode = config('final_project.staff_referral_code');
        if (! is_string($expectedCode) || $expectedCode === '') {
            throw ValidationException::withMessages([
                'referral_code' => 'Staff account creation is not configured. Please contact the manager.',
            ]);
        }

        $throttleKey = Str::transliterate('final-project-register|'.$request->ip());

        if (RateLimiter::tooManyAttempts($throttleKey, 5)) {
            throw ValidationException::withMessages([
                'referral_code' => sprintf(
                    'Too many registration attempts. Please try again in %d seconds.',
                    RateLimiter::availableIn($throttleKey),
                ),
            ]);
        }

        RateLimiter::hit($throttleKey, 60);

        $data = $request->validate([
            'referral_code' => ['required', 'string', 'max:128'],
            'username' => ['required', 'string', 'max:50', 'unique:final_project.users,username'],
            'full_name' => ['required', 'string', 'max:100'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);

        if (! hash_equals($expectedCode, $data['referral_code'])) {
            throw ValidationException::withMessages([
                'referral_code' => 'The referral code is invalid.',
            ]);
        }

        unset($data['referral_code']);

        $user = FinalProjectUser::query()->create($data);
        RateLimiter::clear($throttleKey);
        Auth::guard('final_project')->login($user);
        $request->session()->regenerate();

        return redirect()->route('final-project.home');
    }

    public function logout(Request $request): RedirectResponse
    {
        Auth::guard('final_project')->logout();
        $request->session()->regenerate();
        $request->session()->regenerateToken();

        return redirect()->route('final-project.login');
    }
}
