@if ($bannerAnnouncement)
    <aside class="fb-announcement fb-announcement-{{ $bannerAnnouncement->type }}" aria-label="Duyuru">
        <p><strong>{{ $bannerAnnouncement->title }}</strong> {{ str($bannerAnnouncement->body)->limit(180) }}
            @if ($bannerAnnouncement->action_url)
                <a href="{{ $bannerAnnouncement->action_url }}">{{ $bannerAnnouncement->action_text ?: 'Detaya git' }}</a>
            @endif
        </p>
        <form method="POST" action="{{ route('notifications.dismiss', $bannerAnnouncement) }}">@csrf<button type="submit" aria-label="Duyuruyu kapat"><x-icon name="x" /></button></form>
    </aside>
@endif
@if (session('success'))
    <div class="fb-flash fb-flash-success" role="status"><x-icon name="check" />{{ session('success') }}</div>
@endif
@if (session('error'))
    <div class="fb-flash fb-flash-error" role="alert"><x-icon name="alert" />{{ session('error') }}</div>
@endif
