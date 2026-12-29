@extends('layouts.admin')

@section('title', 'Hata detayı · Fresh Blogs')

@section('content')
    <div class="fb-admin-content">
        <a href="{{ route('admin.logs.index') }}" class="fb-reading-back"><x-icon name="arrow-left" /> Hata kayıtlarına dön</a>
        <header class="fb-page-header fb-ops-detail-header"><div><h1>{{ $log->message }}</h1><p class="fb-page-count">{{ $log->exception }}</p></div><span class="fb-tag">{{ $log->status === 'open' ? 'Açık' : 'Çözüldü' }}</span></header>
        <dl class="fb-ops-facts">
            @foreach ([
                'Adres' => trim($log->method.' '.$log->url),
                'Dosya' => $log->file.':'.$log->line,
                'Kullanıcı' => $log->user_name ? "{$log->user_name} ({$log->user_email})" : 'Ziyaretçi',
                'Tarih' => $log->created_at?->format('d.m.Y H:i:s'),
                'IP / Tarayıcı' => trim($log->ip_address.' · '.$log->user_agent, ' ·') ?: '—',
                'Çözen' => $log->resolved_at ? ($log->resolver?->name ?? 'Silinmiş hesap').' · '.$log->resolved_at->format('d.m.Y H:i') : 'Henüz çözülmedi',
            ] as $label => $value)<div><dt>{{ $label }}</dt><dd>{{ $value }}</dd></div>@endforeach
        </dl>
        <pre class="fb-ops-trace" tabindex="0">{{ $log->trace }}</pre>
        <div class="fb-ops-actions">
            @if ($log->status === 'open')
                <form method="POST" action="{{ route('admin.logs.resolve', $log) }}">@csrf<button type="submit" class="fb-button fb-button-primary">Çözüldü işaretle</button></form>
            @else
                <form method="POST" action="{{ route('admin.logs.reopen', $log) }}">@csrf<button type="submit" class="fb-button">Yeniden aç</button></form>
            @endif
            <form method="POST" action="{{ route('admin.logs.destroy', $log) }}" data-confirm="Hata kaydı silinsin mi?">@csrf @method('DELETE')<button type="submit" class="fb-button fb-button-danger">Sil</button></form>
        </div>
    </div>
@endsection
