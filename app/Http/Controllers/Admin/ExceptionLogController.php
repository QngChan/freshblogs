<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ExceptionLog;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ExceptionLogController extends Controller
{
    public function index(Request $request): View
    {
        $status = $request->string('status')->toString();
        $search = $request->string('q')->trim()->toString();
        $query = ExceptionLog::query()
            ->when(in_array($status, ['open', 'resolved'], true), fn (Builder $query) => $query->where('status', $status))
            ->when($search !== '', fn (Builder $query) => $query->where(fn (Builder $query) => $query
                ->whereLike('message', "%{$search}%")
                ->orWhereLike('exception', "%{$search}%")
                ->orWhereLike('url', "%{$search}%")))
            ->latest('id');

        return view('admin.logs.index', [
            'logs' => $query->paginate(20)->withQueryString(),
            'totalCount' => ExceptionLog::query()->count(),
            'openCount' => ExceptionLog::query()->where('status', 'open')->count(),
            'todayCount' => ExceptionLog::query()->whereDate('created_at', today())->count(),
        ]);
    }

    public function show(ExceptionLog $log): View
    {
        return view('admin.logs.show', ['log' => $log->load('resolver')]);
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

    public function destroyResolved(): RedirectResponse
    {
        $count = ExceptionLog::query()->where('status', 'resolved')->delete();

        return redirect()->route('admin.logs.index')->with('success', "{$count} çözülmüş hata kaydı silindi.");
    }
}
