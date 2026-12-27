@extends('layouts.admin')

@section('title', $message->subject.' · Fresh Blogs')

@section('content')
    <div class="fb-admin-content">
        <a href="{{ route('admin.contact-messages.index') }}" class="fb-reading-back"><x-icon name="arrow-left" /> Mesajlara dön</a>
        <header class="fb-page-header fb-ops-detail-header"><div><h1>{{ $message->subject }}</h1><p class="fb-page-count">{{ $statuses[$message->status] ?? $message->status }}, {{ $message->created_at->format('d.m.Y H:i') }}</p></div></header>
        <div class="fb-ops-columns">
            <section class="fb-panel">
                <h2 class="fb-panel-title"><span>{{ $message->senderName() }}</span>@if ($message->user)<a href="{{ route('admin.users.show', $message->user) }}">Üye profili</a>@else<small>Ziyaretçi</small>@endif</h2>
                @if ($message->senderEmail())<p class="fb-ops-meta"><span>{{ $message->senderEmail() }}</span></p>@endif
                <p class="fb-ops-body">{{ $message->body }}</p>
            </section>
            <section class="fb-panel">
                <h2 class="fb-panel-title"><span>Yanıt</span>@if ($message->replied_at)<small>{{ $message->repliedBy?->name }} · {{ $message->replied_at->format('d.m.Y H:i') }}</small>@endif</h2>
                <form method="POST" action="{{ route('admin.contact-messages.update', $message) }}" class="fb-form">
                    @csrf @method('PUT')
                    <div class="fb-field"><label for="reply">Yanıt metni</label><textarea id="reply" name="reply" rows="7" required maxlength="5000" class="fb-input resize-y">{{ old('reply', $message->reply) }}</textarea>@error('reply')<p class="fb-form-error">{{ $message }}</p>@enderror</div>
                    <div class="fb-field"><label for="status">Durum</label><select id="status" name="status" class="fb-input">@foreach ($statuses as $key => $label)<option value="{{ $key }}" @selected(old('status', $message->status === 'open' ? 'closed' : $message->status) === $key)>{{ $label }}</option>@endforeach</select></div>
                    <button type="submit" class="fb-button fb-button-primary w-fit">Yanıtla</button>
                    <p class="fb-ops-muted">{{ $message->user_id ? 'Yanıt, üyenin mesajlarına ve bildirimlerine düşer.' : 'Ziyaretçinin hesabı yok; yanıtı kaydettikten sonra e-postayla ilet.' }}</p>
                </form>
                <div class="fb-ops-actions">
                    @if ($message->reply && ! $message->user_id && $message->senderEmail())
                        <a class="fb-button" href="mailto:{{ $message->senderEmail() }}?subject={{ rawurlencode('Yanıt: '.$message->subject) }}&body={{ rawurlencode($message->reply) }}">E-postayla gönder</a>
                    @endif
                    <form method="POST" action="{{ route('admin.contact-messages.destroy', $message) }}" data-confirm="Mesaj kalıcı olarak silinsin mi?">@csrf @method('DELETE')<button type="submit" class="fb-button fb-button-danger">Mesajı sil</button></form>
                </div>
            </section>
        </div>
    </div>
@endsection
