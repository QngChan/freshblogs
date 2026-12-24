@extends('layouts.admin')

@section('title', 'Etkinlik günlüğü · Fresh Blogs')

@section('content')
    <div class="fb-admin-content"><header class="fb-page-header"><div><span class="fb-mono-label">Denetim izi / Audit</span><h1 class="fb-page-title">Etkinlik günlüğü.</h1></div></header><div class="fb-post-list mt-8">@forelse ($logs as $log)<div class="fb-post-card"><span class="fb-feed-index">{{ $log->created_at->format('d.m') }}</span><span><h3>{{ $log->description }}</h3><span class="fb-post-card-meta"><span>{{ $log->user?->name ?? 'Sistem' }}</span><span>{{ $log->action }}</span><span>{{ $log->ip_address ?? 'IP yok' }}</span></span></span><span class="fb-card-kicker">{{ $log->created_at->format('H:i') }}</span></div>@empty<div class="fb-empty">Henüz etkinlik kaydı yok.</div>@endforelse</div><div class="mt-6">{{ $logs->links() }}</div></div>
@endsection
