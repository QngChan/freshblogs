<?php

namespace App\Http\Middleware;

use App\Models\PageVisit;
use App\Models\Post;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class TrackPageVisit
{
    /**
     * Başarıyla açılan HTML sayfalarını istatistik için kaydeder. Oturum kimliği yalnızca özet (hash) olarak saklanır.
     */
    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);

        if ($this->shouldTrack($request, $response)) {
            $post = $request->route('post');

            PageVisit::query()->create([
                'user_id' => $request->user()?->id,
                'post_id' => $post instanceof Post ? $post->id : null,
                'path' => mb_substr('/'.ltrim($request->path(), '/'), 0, 500),
                'route_name' => $request->route()?->getName(),
                'session_hash' => hash_hmac('sha256', $request->session()->getId(), config('app.key')),
                'visited_at' => now(),
            ]);
        }

        return $response;
    }

    private function shouldTrack(Request $request, Response $response): bool
    {
        return $request->isMethod('GET')
            && $response->getStatusCode() === 200
            && str_starts_with((string) $response->headers->get('Content-Type'), 'text/html')
            && ! $request->ajax()
            && ! $request->is('admin', 'admin/*')
            && ! $request->prefetch()
            && ! $request->session()->has('impersonator_id');
    }
}
