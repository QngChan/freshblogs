<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ImpersonationController extends Controller
{
    /**
     * Yönetici siteyi seçtiği kullanıcının gözünden görür.
     */
    public function store(Request $request, User $user): RedirectResponse
    {
        if ($user->hasRole('admin') || $user->isSuspended()) {
            return back()->with('error', 'Yönetici veya askıdaki hesaplar görüntülenemez.');
        }

        $admin = $request->user();
        ActivityLog::record($admin, 'user.impersonated', "Kullanıcı olarak görüntüleme başladı: {$user->email}", $user, [], $request->ip());
        Auth::login($user);
        $request->session()->put('impersonator_id', $admin->id);

        return redirect()->route('dashboard')->with('success', "Siteyi {$user->name} olarak görüntülüyorsun.");
    }

    public function destroy(Request $request): RedirectResponse
    {
        $impersonatedUser = $request->user();
        $admin = User::query()->where('role', 'admin')->whereNull('suspended_at')->find($request->session()->pull('impersonator_id'));

        if ($admin === null) {
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return redirect()->route('login');
        }

        Auth::login($admin);

        return $impersonatedUser === null
            ? redirect()->route('admin.users.index')
            : redirect()->route('admin.users.show', $impersonatedUser)->with('success', 'Yönetici hesabına döndün.');
    }
}
