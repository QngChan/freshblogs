@extends('layouts.admin')

@section('title', 'Hata kayıtları · Fresh Blogs')

@section('content')
    <div class="fb-admin-content"><header class="fb-page-header"><div><span class="fb-mono-label">Sistem sağlığı / Errors</span><h1 class="fb-page-title">Hata kayıtları.</h1></div></header><div class="fb-stat-grid mt-8 grid-cols-2"><div class="fb-stat"><span>Toplam kayıt</span><strong>{{ number_format($totalCount, 0, ',', '.') }}</strong></div><div class="fb-stat"><span>Bugünkü kayıt</span><strong>{{ number_format($todayCount, 0, ',', '.') }}</strong></div></div><div class="fb-post-list mt-8">@forelse ($logs as $log)<a href="{{ route('admin.logs.show', $log) }}" class="fb-post-card"><span class="fb-feed-index">{{ $log->status }}</span><span><h3>{{ $log->message }}</h3><span class="fb-post-card-meta"><span>{{ $log->exception }}</span><span>{{ $log->route_name ?: 'route yok' }}</span><span>{{ $log->created_at?->format('d.m.Y H:i') }}</span></span></span><span class="fb-card-arrow">↗</span></a>@empty<div class="fb-empty">Henüz hata kaydı yok.</div>@endforelse</div><div class="mt-6">{{ $logs->links() }}</div></div>
@endsection
