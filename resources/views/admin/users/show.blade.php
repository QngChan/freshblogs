@extends('layouts.admin')

@section('title', $user->name.' · Fresh Blogs')

@section('content')
    @php($isSelf = $user->is(auth()->user()))
    <div class="fb-admin-content">
        <a href="{{ route('admin.users.index') }}" class="fb-reading-back"><x-icon name="arrow-left" /> Kullanıcılara dön</a>
        <header class="fb-page-header fb-ops-detail-header">
            <div><h1>{{ $user->name }}</h1><p class="fb-page-count">{{ $roles[$user->role] ?? $user->role }}, {{ $user->created_at?->format('d.m.Y') }} tarihinden beri</p><p class="fb-page-lede">{{ $user->email }}</p></div>
            <div class="fb-ops-header-actions">
                <a href="{{ route('authors.show', $user) }}" class="fb-button">Yazar sayfası</a>
                @unless ($user->hasRole('admin') || $user->isSuspended())
                    <form method="POST" action="{{ route('admin.users.impersonate', $user) }}">@csrf<button type="submit" class="fb-button fb-button-primary">Kullanıcı olarak görüntüle</button></form>
                @endunless
            </div>
        </header>
        @if ($user->isSuspended())
            <p class="fb-ops-notice" role="status"><strong>{{ $user->suspended_at->format('d.m.Y H:i') }} tarihinden beri askıda.</strong> {{ $user->suspension_reason }}</p>
        @endif
        <dl class="fb-ops-stats">
            @foreach ([['Yazı', $user->posts_count], ['Yorum', $user->comments_count], ['Sayfa ziyareti', $user->page_visits_count], ['Okuduğu yazı', $user->reading_history_count]] as [$label, $value])<div><dt>{{ $label }}</dt><dd><strong>{{ number_format($value, 0, ',', '.') }}</strong></dd></div>@endforeach
        </dl>

        <div class="fb-ops-columns fb-ops-stacked">
            <section class="fb-panel">
                <h2 class="fb-panel-title"><span>Son okuduğu yazılar</span></h2>
                <ul class="fb-ops-ranking">
                    @forelse ($readPosts as $entry)
                        <li><a href="{{ route('posts.show', $entry->post) }}">{{ $entry->post->title }}</a><small>%{{ $entry->progress }} · {{ $entry->last_read_at?->format('d.m.Y H:i') }}</small></li>
                    @empty
                        <li class="fb-ops-muted">Henüz okuduğu yazı yok.</li>
                    @endforelse
                </ul>
            </section>
            <section class="fb-panel">
                <h2 class="fb-panel-title"><span>Son ziyaretler</span></h2>
                <ul class="fb-ops-ranking">
                    @forelse ($visits as $visit)
                        <li><a href="{{ url($visit->path) }}">{{ $visit->post?->title ?? $visit->path }}</a><small>{{ $visit->visited_at->format('d.m.Y H:i') }}</small></li>
                    @empty
                        <li class="fb-ops-muted">Henüz kayıtlı ziyaret yok.</li>
                    @endforelse
                </ul>
            </section>
            <section class="fb-panel">
                <h2 class="fb-panel-title"><span>Hesap bilgileri</span></h2>
                <form method="POST" action="{{ route('admin.users.update', $user) }}" class="fb-form">
                    @csrf @method('PUT')
                    <div class="fb-field"><label for="name">Ad</label><input id="name" name="name" value="{{ old('name', $user->name) }}" required maxlength="255" class="fb-input">@error('name')<p class="fb-form-error">{{ $message }}</p>@enderror</div>
                    <div class="fb-field"><label for="email">E-posta</label><input id="email" type="email" name="email" value="{{ old('email', $user->email) }}" required maxlength="255" class="fb-input">@error('email')<p class="fb-form-error">{{ $message }}</p>@enderror</div>
                    @if ($isSelf)
                        <input type="hidden" name="role" value="{{ $user->role }}">
                        <p class="fb-ops-muted">Kendi rolünü değiştiremezsin.</p>
                    @else
                        <div class="fb-field"><label for="role">Rol</label><select id="role" name="role" class="fb-input">@foreach ($roles as $key => $label)<option value="{{ $key }}" @selected(old('role', $user->role) === $key)>{{ $label }}</option>@endforeach</select>@error('role')<p class="fb-form-error">{{ $message }}</p>@enderror</div>
                    @endif
                    <button type="submit" class="fb-button fb-button-primary w-fit">Bilgileri kaydet</button>
                </form>
            </section>
            <section class="fb-panel">
                <h2 class="fb-panel-title"><span>Yeni parola</span></h2>
                <form method="POST" action="{{ route('admin.users.password', $user) }}" class="fb-form">
                    @csrf @method('PUT')
                    <div class="fb-field"><label for="password">Parola</label><input id="password" type="password" name="password" required autocomplete="new-password" class="fb-input">@error('password')<p class="fb-form-error">{{ $message }}</p>@enderror</div>
                    <div class="fb-field"><label for="password_confirmation">Parola tekrarı</label><input id="password_confirmation" type="password" name="password_confirmation" required autocomplete="new-password" class="fb-input"></div>
                    <button type="submit" class="fb-button w-fit">Parolayı değiştir</button>
                    <p class="fb-ops-muted">Kullanıcının diğer açık oturumları kapatılır.</p>
                </form>
            </section>
            <section class="fb-panel">
                <h2 class="fb-panel-title"><span>Son işlemleri</span></h2>
                <ul class="fb-ops-ranking">
                    @forelse ($activities as $activity)
                        <li><span>{{ $activity->description }}</span><small>{{ $activity->created_at->format('d.m.Y H:i') }}</small></li>
                    @empty
                        <li class="fb-ops-muted">Kayıtlı işlem yok.</li>
                    @endforelse
                </ul>
            </section>
            @unless ($isSelf)
                <section class="fb-panel">
                    <h2 class="fb-panel-title"><span>Erişim</span></h2>
                    @if ($user->isSuspended())
                        <form method="POST" action="{{ route('admin.users.unsuspend', $user) }}">@csrf<button type="submit" class="fb-button fb-button-primary">Askıyı kaldır</button></form>
                    @else
                        <form method="POST" action="{{ route('admin.users.suspend', $user) }}" class="fb-form" data-confirm="{{ $user->name }} askıya alınsın mı?">
                            @csrf
                            <div class="fb-field"><label for="suspension_reason">Askıya alma nedeni <small>kullanıcı girişte görür</small></label><textarea id="suspension_reason" name="suspension_reason" rows="3" required maxlength="500" class="fb-input resize-y">{{ old('suspension_reason') }}</textarea>@error('suspension_reason')<p class="fb-form-error">{{ $message }}</p>@enderror</div>
                            <button type="submit" class="fb-button w-fit">Askıya al</button>
                        </form>
                    @endif
                    <form method="POST" action="{{ route('admin.users.destroy', $user) }}" class="fb-ops-actions" data-confirm="{{ $user->name }} ve tüm yazıları, yorumları kalıcı olarak silinsin mi?">@csrf @method('DELETE')<button type="submit" class="fb-button fb-button-danger">Hesabı sil</button></form>
                </section>
            @endunless
        </div>
    </div>
@endsection
