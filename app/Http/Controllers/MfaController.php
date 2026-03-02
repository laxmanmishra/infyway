<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;
use Inertia\Inertia;
use PragmaRX\Google2FALaravel\Facade as Google2FA;

class MfaController extends Controller
{
    public function challenge()
    {
        return Inertia::render('Mfa/Challenge');
    }

    public function verifyChallenge(Request $request): RedirectResponse
    {
        $request->validate([
            'otp' => ['required', 'string', 'max:10'],
        ]);

        $user = $request->user();

        abort_unless($user, 403);

        $this->ensureChallengeIsNotRateLimited($request, (int) $user->id);

        if (! $user->mfa_enabled || empty($user->mfa_secret_encrypted)) {
            $request->session()->put('mfa_verified', true);
            return redirect()->intended(route('dashboard', absolute: false));
        }

        $secret = Crypt::decryptString($user->mfa_secret_encrypted);
        $isValid = Google2FA::verifyKey($secret, $request->string('otp'));

        if (! $isValid) {
            RateLimiter::hit($this->challengeThrottleKey($request, (int) $user->id));
            return back()->withErrors([
                'otp' => 'Invalid code.',
            ]);
        }

        RateLimiter::clear($this->challengeThrottleKey($request, (int) $user->id));

        $request->session()->put('mfa_verified', true);

        return redirect()->intended(route('dashboard', absolute: false));
    }

    public function settings(Request $request)
    {
        $user = $request->user();

        abort_unless($user, 403);

        $isEnabled = (bool) $user->mfa_enabled;

        $qrSvg = null;

        if (! $isEnabled) {
            $secret = $request->session()->get('mfa_setup_secret');

            if (! $secret) {
                $secret = Google2FA::generateSecretKey();
                $request->session()->put('mfa_setup_secret', $secret);
            }

            $qrSvg = Google2FA::getQRCodeInline(
                config('app.name'),
                $user->email,
                $secret
            );
        }

        return Inertia::render('Mfa/Settings', [
            'isEnabled' => $isEnabled,
            'qrSvg' => $qrSvg,
        ]);
    }

    public function enable(Request $request): RedirectResponse
    {
        $request->validate([
            'otp' => ['required', 'string', 'max:10'],
        ]);

        $user = $request->user();

        abort_unless($user, 403);

        $this->ensureEnableIsNotRateLimited($request, (int) $user->id);

        $secret = $request->session()->get('mfa_setup_secret');

        if (! $secret) {
            return back()->withErrors([
                'otp' => 'Setup expired. Please reload the page and try again.',
            ]);
        }

        $isValid = Google2FA::verifyKey($secret, $request->string('otp'));

        if (! $isValid) {
            RateLimiter::hit($this->enableThrottleKey($request, (int) $user->id));
            return back()->withErrors([
                'otp' => 'Invalid code.',
            ]);
        }

        RateLimiter::clear($this->enableThrottleKey($request, (int) $user->id));

        $user->forceFill([
            'mfa_enabled' => true,
            'mfa_secret_encrypted' => Crypt::encryptString($secret),
        ])->save();

        $request->session()->forget('mfa_setup_secret');
        $request->session()->put('mfa_verified', true);

        return redirect()->route('mfa.settings');
    }

    public function disable(Request $request): RedirectResponse
    {
        $request->validate([
            'password' => ['required', 'current_password'],
        ]);

        $user = $request->user();

        abort_unless($user, 403);

        $user->forceFill([
            'mfa_enabled' => false,
            'mfa_secret_encrypted' => null,
        ])->save();

        $request->session()->forget(['mfa_setup_secret', 'mfa_verified']);

        Auth::logoutOtherDevices((string) $request->input('password'));

        return redirect()->route('mfa.settings');
    }

    protected function ensureChallengeIsNotRateLimited(Request $request, int $userId): void
    {
        $key = $this->challengeThrottleKey($request, $userId);

        if (! RateLimiter::tooManyAttempts($key, 5)) {
            return;
        }

        $seconds = RateLimiter::availableIn($key);

        throw ValidationException::withMessages([
            'otp' => trans('auth.throttle', [
                'seconds' => $seconds,
                'minutes' => ceil($seconds / 60),
            ]),
        ]);
    }

    protected function challengeThrottleKey(Request $request, int $userId): string
    {
        return 'mfa_challenge|'.$userId.'|'.$request->ip();
    }

    protected function ensureEnableIsNotRateLimited(Request $request, int $userId): void
    {
        $key = $this->enableThrottleKey($request, $userId);

        if (! RateLimiter::tooManyAttempts($key, 5)) {
            return;
        }

        $seconds = RateLimiter::availableIn($key);

        throw ValidationException::withMessages([
            'otp' => trans('auth.throttle', [
                'seconds' => $seconds,
                'minutes' => ceil($seconds / 60),
            ]),
        ]);
    }

    protected function enableThrottleKey(Request $request, int $userId): string
    {
        return 'mfa_enable|'.$userId.'|'.$request->ip();
    }
}
