<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ExceptionLog;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ExceptionLogController extends Controller
{
    public function index(Request $request): View
    {
        $query = ExceptionLog::query()->latest();

        if ($request->string('level')->toString() === 'error') {
            $query->where('level', 'error');
        }

        if (in_array($request->string('status')->toString(), ['open', 'resolved'], true)) {
            $query->where('status', $request->string('status')->toString());
        }

        return view('admin.logs.index', [
            'logs' => $query->paginate(20)->withQueryString(),
            'totalCount' => ExceptionLog::query()->count(),
            'todayCount' => ExceptionLog::query()->whereDate('created_at', today())->count(),
        ]);
    }

    public function show(ExceptionLog $log): View
    {
        return view('admin.logs.show', compact('log'));
    }

    public function resolve(Request $request, ExceptionLog $log): RedirectResponse
    {
        $log->update(['status' => 'resolved', 'resolved_at' => now(), 'resolved_by' => $request->user()->id]);

        return back()->with('success', 'Hata kaydı çözüldü olarak işaretlendi.');
    }

    public function reopen(ExceptionLog $log): RedirectResponse
    {
        $log->update(['status' => 'open', 'resolved_at' => null, 'resolved_by' => null]);

        return back()->with('success', 'Hata kaydı yeniden açıldı.');
    }

    public function destroy(ExceptionLog $log): RedirectResponse
    {
        $log->delete();

        return redirect()->route('admin.logs.index')->with('success', 'Hata kaydı silindi.');
    }
}
