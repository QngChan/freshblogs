<?php

namespace App\Http\Controllers;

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

            return $session;
        });

        return view('account.sessions', compact('sessions'));
    }

    public function destroy(Request $request, string $sessionId): RedirectResponse
    {
        abort_if($sessionId === $request->session()->getId(), 422, 'Aktif oturum kapatılamaz.');
        DB::table('sessions')->where('id', $sessionId)->where('user_id', $request->user()->id)->delete();

        return back()->with('success', 'Oturum kapatıldı.');
    }
}
