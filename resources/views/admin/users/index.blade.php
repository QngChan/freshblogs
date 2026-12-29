@extends('layouts.admin')

@section('title', 'Kullanıcılar · Fresh Blogs')

@section('content')
    <div class="fb-admin-content">
        <header class="fb-page-header"><div><h1 class="fb-page-title">Kullanıcılar</h1><p class="fb-page-lede">{{ number_format($users->total(), 0, ',', '.') }} hesap listeleniyor.</p></div><a href="{{ route('admin.users.export', request()->only(['q', 'role', 'status'])) }}" class="fb-button">CSV indir</a></header>
        <form method="GET" class="fb-ops-filter">
            <label class="fb-ops-filter-search"><span>Ara</span><input type="search" name="q" value="{{ request('q') }}" class="fb-input" placeholder="Ad veya e-posta"></label>
            <label><span>Rol</span><select name="role" class="fb-input"><option value="">Tümü</option>@foreach ($roles as $key => $label)<option value="{{ $key }}" @selected(request('role') === $key)>{{ $label }}</option>@endforeach</select></label>
            <label><span>Durum</span><select name="status" class="fb-input"><option value="">Tümü</option><option value="active" @selected(request('status') === 'active')>Aktif</option><option value="suspended" @selected(request('status') === 'suspended')>Askıda</option></select></label>
            <button type="submit" class="fb-button">Filtrele</button>
        </form>
        @if ($users->isEmpty())
            <div class="fb-empty mt-6"><strong>Kullanıcı bulunamadı.</strong><p>Arama veya filtreleri değiştir.</p></div>
        @else
            <div class="fb-ops-table-wrap mt-6"><table class="fb-ops-table">
                <thead><tr><th scope="col">Kullanıcı</th><th scope="col">Rol</th><th scope="col">Durum</th><th scope="col" class="is-optional">Yazı</th><th scope="col" class="is-optional">Yorum</th><th scope="col" class="is-optional">Kayıt</th></tr></thead>
                <tbody>
                    @foreach ($users as $user)
                        <tr>
                            <td><a href="{{ route('admin.users.show', $user) }}"><strong>{{ $user->name }}</strong></a><small>{{ $user->email }}</small></td>
                            <td>{{ $roles[$user->role] ?? $user->role }}</td>
                            <td>@if ($user->isSuspended())<span class="fb-ops-warning">Askıda</span>@else Aktif @endif</td>
                            <td class="is-optional">{{ $user->posts_count }}</td>
                            <td class="is-optional">{{ $user->comments_count }}</td>
                            <td class="is-optional is-nowrap">{{ $user->created_at?->format('d.m.Y') }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table></div>
            <div class="mt-6">{{ $users->links() }}</div>
        @endif
    </div>
@endsection
