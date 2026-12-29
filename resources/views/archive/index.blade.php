@extends('layouts.fresh')

@php
    $monthName = fn (int $number): string => \Illuminate\Support\Carbon::create(2000, $number)->translatedFormat('F');
    $heading = $year ? trim(($month ? $monthName($month).' ' : '').$year) : 'Tüm yazılar';
@endphp

@section('title', ($year ? $heading.' arşivi' : 'Arşiv').' · Fresh Blogs')
@section('canonical', route('archive', array_filter(['year' => $year, 'month' => $month])))

@section('content')
    <main class="fb-page">
        <header class="fb-page-header"><div><h1 class="fb-page-title">{{ $heading }}</h1><p class="fb-page-lede">{{ $posts->total() }} yazı listeleniyor.</p></div></header>

        <div class="fb-layout-grid fb-archive-grid">
            <section class="fb-main-column" aria-label="Yazılar">
                @forelse ($posts->groupBy(fn ($post) => $post->published_at->translatedFormat('F Y')) as $period => $monthPosts)
                    <h2 class="fb-archive-month">{{ $period }}</h2>
                    <div class="fb-post-list">
                        @foreach ($monthPosts as $post)
                            <a href="{{ route('posts.show', $post) }}" class="fb-post-card"><span class="min-w-0"><h3>{{ $post->title }}</h3><p>{{ $post->published_at->translatedFormat('d F') }} · {{ $post->author->name }} · {{ $post->read_time_minutes }} dk okuma @foreach ($post->categories->take(1) as $category)· {{ $category->name }}@endforeach</p></span></a>
                        @endforeach
                    </div>
                @empty
                    <div class="fb-empty"><strong>Bu dönemde yazı yok.</strong><p><a href="{{ route('archive') }}" class="fb-inline-link">Tüm arşive dön</a></p></div>
                @endforelse
                <div class="mt-6">{{ $posts->links() }}</div>
            </section>
            <aside class="fb-side-column">
                <nav class="fb-panel" aria-label="Arşiv dönemleri">
                    <h2 class="fb-panel-title"><span>Dönemler</span>@if ($year)<a href="{{ route('archive') }}">Tümü</a>@endif</h2>
                    @foreach ($periods as $periodYear => $months)
                        <details class="fb-archive-year" @if ($year === $periodYear || ($year === null && $loop->first)) open @endif>
                            <summary>{{ $periodYear }} <small>{{ $months->sum() }}</small></summary>
                            <div class="fb-tag-list">
                                <a href="{{ route('archive', ['year' => $periodYear]) }}" class="fb-tag {{ $year === $periodYear && ! $month ? 'is-active' : '' }}">Tüm yıl</a>
                                @foreach ($months as $periodMonth => $count)
                                    <a href="{{ route('archive', ['year' => $periodYear, 'month' => $periodMonth]) }}" class="fb-tag {{ $year === $periodYear && $month === $periodMonth ? 'is-active' : '' }}">{{ $monthName($periodMonth) }} <small>{{ $count }}</small></a>
                                @endforeach
                            </div>
                        </details>
                    @endforeach
                </nav>
            </aside>
        </div>
    </main>
@endsection
