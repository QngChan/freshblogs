<?php

namespace App\Http\Controllers\Settings;

use App\Http\Controllers\Controller;
use App\Http\Requests\Settings\PasswordUpdateRequest;
use App\Http\Requests\Settings\TwoFactorAuthenticationRequest;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Validation\Rules\Password;
use Laravel\Fortify\Features;
use Laravel\Fortify\Fortify;

class SecurityController extends Controller
{
    /**
     * Show the user's security settings page.
     */
    public function edit(TwoFactorAuthenticationRequest $request): View
    {
        $props = [
            'canManagePasskeys' => Features::canManagePasskeys(),
            'canManageTwoFactor' => Features::canManageTwoFactorAuthentication(),
            ...(Features::canManageTwoFactorAuthentication() ? [
                'twoFactorEnabled' => $request->user()->hasEnabledTwoFactorAuthentication(),
                'requiresConfirmation' => Fortify::confirmsTwoFactorAuthentication(),
                'twoFactorPending' => $request->user()->two_factor_secret !== null && $request->user()->two_factor_confirmed_at === null,
                'passwordConfirmed' => time() - $request->session()->get('auth.password_confirmed_at', 0) < config('auth.password_timeout', 10800),
            ] : []),
            'passkeys' => Features::canManagePasskeys()
                ? $request->user()
                    ->passkeys()
                    ->select(['id', 'name', 'credential', 'created_at', 'last_used_at'])
                    ->latest()
                    ->get()
                    ->map(fn ($passkey) => [
                        'id' => $passkey->id,
                        'name' => $passkey->name,
                        'authenticator' => $passkey->authenticator,
                        'created_at_diff' => $passkey->created_at->diffForHumans(),
                        'last_used_at_diff' => $passkey->last_used_at?->diffForHumans(),
                    ])
                    ->values()
                    ->all()
                : [],
            'passwordRules' => Password::defaults()->toPasswordRulesString(),
        ];

        return view('settings.security', $props);
    }

    /**
     * Update the user's password.
     */
    public function update(PasswordUpdateRequest $request): RedirectResponse
    {
        $request->user()->update([
            'password' => $request->password,
        ]);
        $request->user()->closeSessions(except: $request->session()->getId());

        return back()->with('success', 'Şifren güncellendi. Diğer cihazlardaki oturumların kapatıldı.');
    }
}
