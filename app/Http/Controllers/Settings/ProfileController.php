<?php

namespace App\Http\Controllers\Settings;

use App\Http\Controllers\Controller;
use App\Http\Requests\Settings\ProfileDeleteRequest;
use App\Http\Requests\Settings\ProfileUpdateRequest;
use App\Models\User;
use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ProfileController extends Controller
{
    /**
     * Show the user's profile settings page.
     */
    public function edit(Request $request): View
    {
        return view('settings.profile', [
            'mustVerifyEmail' => $request->user() instanceof MustVerifyEmail,
            'status' => $request->session()->get('status'),
        ]);
    }

    /**
     * Update the user's profile information.
     */
    public function update(ProfileUpdateRequest $request): RedirectResponse
    {
        $request->user()->fill($request->validated());

        $emailChanged = $request->user()->isDirty('email');

        if ($emailChanged) {
            $request->user()->email_verified_at = null;
        }

        $request->user()->save();

        if ($emailChanged) {
            $request->user()->sendEmailVerificationNotification();
        }

        return to_route('profile.edit')->with('success', $emailChanged
            ? 'Profilin güncellendi. Yeni e-posta adresine doğrulama bağlantısı gönderdik.'
            : 'Profil bilgileri güncellendi.');
    }

    /**
     * Yerel kurulumda e-postalar log dosyasına yazıldığı için doğrulamayı tek tıkla tamamlar.
     */
    public function verifyLocally(Request $request): RedirectResponse
    {
        abort_unless(app()->isLocal() && config('mail.default') === 'log', 404);

        $request->user()->markEmailAsVerified();

        return to_route('dashboard')->with('success', 'E-posta adresin doğrulandı.');
    }

    /**
     * Delete the user's profile.
     */
    public function destroy(ProfileDeleteRequest $request): RedirectResponse
    {
        $user = $request->user();

        if ($user->hasRole('admin') && User::query()->where('role', 'admin')->count() === 1) {
            return back()->withErrors(['password' => 'Sitedeki tek yönetici sensin. Hesabını silmeden önce başka bir yönetici ata.']);
        }

        Auth::logout();

        $user->delete();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return to_route('home')->with('success', 'Hesabın ve sana ait veriler silindi.');
    }
}
