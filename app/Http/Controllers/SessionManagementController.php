<?php

namespace App\Http\Controllers;

use App\Services\DeviceName;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class SessionManagementController extends Controller
{
    public function index(Request $request): View
    {
        $sessions = DB::table('sessions')->where('user_id', $request->user()->id)->latest('last_activity')->get()->map(function (object $session) use ($request): object {
            $session->is_current = $session->id === $request->session()->getId();
            $session->device = DeviceName::from($session->user_agent);

            return $session;
        });

        return view('account.sessions', compact('sessions'));
    }

    public function destroy(Request $request, string $sessionId): RedirectResponse
    {
        abort_if($sessionId === $request->session()->getId(), 422, 'Aktif oturum kapatılamaz.');
        DB::table('sessions')->where('id', $sessionId)->where('user_id', $request->user()->id)->delete();
        $request->user()->forgetRememberedDevices();

        return back()->with('success', 'Oturum kapatıldı.');
    }

    public function destroyOthers(Request $request): RedirectResponse
    {
        $request->user()->closeSessions(except: $request->session()->getId());

        return back()->with('success', 'Bu cihaz dışındaki tüm oturumlar kapatıldı.');
    }
}
