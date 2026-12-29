@extends('layouts.admin')

@section('title', 'İletişim mesajları · Fresh Blogs')

@section('content')
    <div class="fb-admin-content">
        <header class="fb-page-header"><div><h1 class="fb-page-title">İletişim mesajları</h1></div></header>
        <nav class="fb-ops-tabs" aria-label="Mesaj durumu">
            <a href="{{ route('admin.contact-messages.index') }}" @class(['is-active' => ! request('status')])>Tümü <small>{{ $statusCounts->sum() }}</small></a>
            @foreach ($statuses as $key => $label)
                <a href="{{ route('admin.contact-messages.index', ['status' => $key]) }}" @class(['is-active' => request('status') === $key])>{{ $label }} <small>{{ $statusCounts[$key] ?? 0 }}</small></a>
            @endforeach
        </nav>
        <form method="GET" class="fb-ops-filter">
            @if (request('status'))<input type="hidden" name="status" value="{{ request('status') }}">@endif
            <label class="fb-ops-filter-search"><span>Ara</span><input type="search" name="q" value="{{ request('q') }}" class="fb-input" placeholder="Konu, mesaj, ad veya e-posta"></label>
            <button type="submit" class="fb-button">Ara</button>
        </form>
        @if ($messages->isEmpty())
            <div class="fb-empty mt-6"><strong>Mesaj yok.</strong><p>İletişim formundan gelenler burada listelenir.</p></div>
        @else
            <ul class="fb-ops-list">
                @foreach ($messages as $message)
                    <li @class(['is-unread' => $message->status === 'open'])>
                        <span class="fb-ops-dot" aria-hidden="true"></span>
                        <div>
                            <a href="{{ route('admin.contact-messages.show', $message) }}"><h2>{{ $message->subject }}</h2></a>
                            <p>{{ str($message->body)->limit(160) }}</p>
                            <p class="fb-ops-meta"><span>{{ $message->senderName() }}</span><span>{{ $message->user_id ? 'Üye' : 'Ziyaretçi' }}</span><span>{{ $message->created_at->format('d.m.Y H:i') }}</span></p>
                        </div>
                        <span class="fb-tag">{{ $statuses[$message->status] ?? $message->status }}</span>
                    </li>
                @endforeach
            </ul>
            <div class="mt-6">{{ $messages->links() }}</div>
        @endif
    </div>
@endsection
