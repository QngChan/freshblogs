<div class="fb-impersonation" role="status">
    <p><span aria-hidden="true">◉</span> <strong>{{ auth()->user()?->name }}</strong> olarak görüntülüyorsun.</p>
    <form method="POST" action="{{ route('impersonation.leave') }}">@csrf @method('DELETE')<button type="submit">Yönetici hesabına dön ↩</button></form>
</div>
