<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;

class ArchiveController extends Controller
{
    /**
     * Yayınlanan yazıları yıl ve aya göre süzülebilir şekilde listeler.
     */
    public function index(Request $request): View
    {
        $year = $request->integer('year');
        $month = $request->integer('month');
        $year = $year >= 1970 && $year <= 2100 ? $year : null;
        $month = $year !== null && $month >= 1 && $month <= 12 ? $month : null;

        // Yıl => (ay => yazı sayısı); en yeni önce.
        $periods = Post::query()->published()->latest('published_at')->pluck('published_at')
            ->groupBy(fn ($date): int => Carbon::parse($date)->year)
            ->map(fn ($dates) => $dates->countBy(fn ($date): int => Carbon::parse($date)->month));

        return view('archive.index', [
            'posts' => Post::query()->published()
                ->with(['author:id,name', 'categories:id,name,slug'])
                ->when($year, fn ($query) => $query->whereYear('published_at', $year))
                ->when($month, fn ($query) => $query->whereMonth('published_at', $month))
                ->latest('published_at')
                ->paginate(18)
                ->withQueryString(),
            'periods' => $periods,
            'year' => $year,
            'month' => $month,
        ]);
    }
}
