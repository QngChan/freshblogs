@extends('layouts.admin')

@section('title', 'Yönetim özeti · Fresh Blogs')

@section('content')
    @php($isAdmin = auth()->user()->hasRole('admin'))
    <div class="fb-admin-content">
        <header class="fb-page-header"><div><h1 class="fb-page-title">Genel bakış</h1><p class="fb-page-lede">İçerik, topluluk ve son 14 günün ziyaret özeti.</p></div></header>

        @if ($isMaintenance)
            <p class="fb-ops-notice" role="status"><strong>Bakım modu açık.</strong> Ziyaretçiler siteyi göremiyor.@if ($isAdmin) <a href="{{ route('admin.settings.edit') }}" class="fb-inline-link">Ayarlardan kapat</a>@endif</p>
        @endif
        <dl class="fb-ops-stats">
            @foreach ([
                ['Kullanıcı', $stats['users'], $stats['suspendedUsers'].' askıda', $isAdmin ? route('admin.users.index') : null],
                ['Yayındaki yazı', $stats['publishedPosts'], $stats['draftPosts'].' taslak · '.$stats['scheduledPosts'].' planlı', route('admin.posts.index')],
                ['Yorum', $stats['comments'], $stats['openReports'].' açık rapor', route('admin.moderation.reports.index')],
                ['Açık mesaj', $stats['openMessages'], $stats['scheduledAnnouncements'].' planlı duyuru', $isAdmin ? route('admin.contact-messages.index', ['status' => 'open']) : null],
            ] as [$label, $value, $detail, $url])
                <div>
                    <dt>@if ($url)<a href="{{ $url }}">{{ $label }}</a>@else{{ $label }}@endif</dt>
                    <dd><strong>{{ number_format($value, 0, ',', '.') }}</strong><small>{{ $detail }}</small></dd>
                </div>
            @endforeach
        </dl>

        <section class="fb-ops-charts" aria-label="Son 14 gün grafikleri">
            @foreach ($charts as $chart)
                @php($max = max(1, ...array_column($chart['days'], 'total')))
                <figure class="fb-ops-chart">
                    <figcaption><span>{{ $chart['title'] }}</span><strong>{{ number_format($chart['total'] ?? array_sum(array_column($chart['days'], 'total')), 0, ',', '.') }}</strong></figcaption>
                    <div class="fb-ops-chart-plot">
                        <span class="fb-ops-chart-max" aria-hidden="true">{{ $max }}</span>
                        <ol>
                            @foreach ($chart['days'] as $day)
                                <li tabindex="0" aria-label="{{ $day['date']->format('d.m.Y') }}: {{ $day['total'] }} {{ $chart['unit'] }}" data-tip="{{ $day['date']->format('d.m') }} · {{ $day['total'] }}">
                                    <span @class(['is-empty' => $day['total'] === 0]) style="height: {{ round($day['total'] / $max * 100, 1) }}%"></span>
                                </li>
                            @endforeach
                        </ol>
                    </div>
                    <div class="fb-ops-chart-axis" aria-hidden="true"><span>{{ $chart['days'][0]['date']->format('d.m') }}</span><span>Bugün</span></div>
                </figure>
            @endforeach
        </section>
        <details class="fb-ops-details">
            <summary>Grafikleri tablo olarak göster</summary>
            <div class="fb-ops-table-wrap"><table class="fb-ops-table">
                <thead><tr><th scope="col">Gün</th>@foreach ($charts as $chart)<th scope="col">{{ $chart['title'] }}</th>@endforeach</tr></thead>
                <tbody>
                    @foreach (array_reverse(array_keys($charts[0]['days'])) as $index)
                        <tr><th scope="row">{{ $charts[0]['days'][$index]['date']->format('d.m.Y') }}</th>@foreach ($charts as $chart)<td>{{ $chart['days'][$index]['total'] }}</td>@endforeach</tr>
                    @endforeach
                </tbody>
            </table></div>
        </details>

        <div class="fb-ops-columns">
            <section class="fb-panel">
                <h2 class="fb-panel-title"><span>En çok okunan yazılar</span><small>14 gün</small></h2>
                <ol class="fb-ops-ranking">
                    @forelse ($topPosts as $visit)
                        <li>
                            <a href="{{ route('posts.show', $visit->post) }}">{{ $visit->post->title }}</a>
                            <strong>{{ number_format($visit->total, 0, ',', '.') }}</strong>
                            <span class="fb-ops-meter" aria-hidden="true"><i style="width: {{ round($visit->total / $topPosts->first()->total * 100) }}%"></i></span>
                        </li>
                    @empty
                        <li class="fb-ops-muted">Bu dönemde yazı görüntülemesi yok.</li>
                    @endforelse
                </ol>
            </section>
            <section class="fb-panel">
                <h2 class="fb-panel-title"><span>Son yazılar</span><a href="{{ route('admin.posts.index') }}">Tümünü gör</a></h2>
                <ul class="fb-ops-ranking">
                    @forelse ($recentPosts as $post)
                        <li><a href="{{ route('posts.show', $post) }}">{{ $post->title }}</a><small>{{ $post->author->name }} · {{ $post->created_at->format('d.m') }} · {{ ['published' => $post->published_at?->isFuture() ? 'Planlı' : 'Yayında', 'archived' => 'Arşivde'][$post->status] ?? 'Taslak' }}</small></li>
                    @empty
                        <li class="fb-ops-muted">Henüz yazı bulunmuyor.</li>
                    @endforelse
                </ul>
            </section>
        </div>
    </div>
@endsection
