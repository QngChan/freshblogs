<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Announcement;
use App\Models\Comment;
use App\Models\CommentReport;
use App\Models\ContactMessage;
use App\Models\PageVisit;
use App\Models\Post;
use App\Models\SiteSetting;
use App\Models\User;
use Carbon\CarbonImmutable;
use Illuminate\Support\Collection;
use Illuminate\View\View;

class DashboardController extends Controller
{
    private const CHART_DAYS = 14;

    public function index(): View
    {
        $since = now()->subDays(self::CHART_DAYS - 1)->startOfDay();

        return view('admin.dashboard', [
            'isMaintenance' => SiteSetting::value('maintenance_mode', false),
            'stats' => [
                'users' => User::query()->count(),
                'suspendedUsers' => User::query()->whereNotNull('suspended_at')->count(),
                'publishedPosts' => Post::query()->published()->count(),
                'draftPosts' => Post::query()->where('status', 'draft')->count(),
                'scheduledPosts' => Post::query()->where('status', 'published')->where('published_at', '>', now())->count(),
                'comments' => Comment::query()->count(),
                'openReports' => CommentReport::query()->where('status', 'open')->count(),
                'openMessages' => ContactMessage::query()->where('status', 'open')->count(),
                'scheduledAnnouncements' => Announcement::query()->where('starts_at', '>', now())->count(),
            ],
            'charts' => [
                [
                    'title' => 'Sayfa görüntüleme',
                    'unit' => 'görüntüleme',
                    'days' => $this->fillDays($since, PageVisit::query()->where('visited_at', '>=', $since)
                        ->selectRaw('DATE(visited_at) as day, COUNT(*) as total')->groupBy('day')->pluck('total', 'day')),
                ],
                [
                    'title' => 'Tekil ziyaretçi',
                    'unit' => 'ziyaretçi',
                    // Aynı kişi birden çok gün gelebilir; toplam günlerin toplamı değildir.
                    'total' => PageVisit::query()->where('visited_at', '>=', $since)->distinct()->count('session_hash'),
                    'days' => $this->fillDays($since, PageVisit::query()->where('visited_at', '>=', $since)
                        ->selectRaw('DATE(visited_at) as day, COUNT(DISTINCT session_hash) as total')->groupBy('day')->pluck('total', 'day')),
                ],
                [
                    'title' => 'Yeni üyelik',
                    'unit' => 'üye',
                    'days' => $this->fillDays($since, User::query()->where('created_at', '>=', $since)
                        ->selectRaw('DATE(created_at) as day, COUNT(*) as total')->groupBy('day')->pluck('total', 'day')),
                ],
            ],
            'topPosts' => PageVisit::query()->with('post.author')
                ->whereNotNull('post_id')
                ->where('visited_at', '>=', $since)
                ->selectRaw('post_id, COUNT(*) as total')
                ->groupBy('post_id')
                ->orderByDesc('total')
                ->limit(5)
                ->get(),
            'recentPosts' => Post::query()->with('author')->latest()->limit(6)->get(),
        ]);
    }

    /**
     * Kayıt olmayan günleri sıfırla doldurur; böylece grafikte gün atlanmaz.
     *
     * @param  Collection<string, int>  $totals
     * @return list<array{date: CarbonImmutable, total: int}>
     */
    private function fillDays(CarbonImmutable $since, Collection $totals): array
    {
        return array_map(function (int $offset) use ($since, $totals): array {
            $date = $since->addDays($offset);

            return ['date' => $date, 'total' => (int) ($totals[$date->toDateString()] ?? 0)];
        }, range(0, self::CHART_DAYS - 1));
    }
}
