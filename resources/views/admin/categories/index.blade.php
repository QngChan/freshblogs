@extends('layouts.admin')

@section('title', 'Kategoriler · Fresh Blogs')

@section('content')
    <div class="fb-admin-content"><header class="fb-page-header"><div><span class="fb-mono-label">İçerik sınıflandırması</span><h1 class="fb-page-title">Kategoriler.</h1></div></header><form method="POST" action="{{ route('admin.categories.store') }}" class="fb-panel mt-8 grid gap-3 sm:grid-cols-[1fr_1.5fr_auto]">@csrf<input name="name" required placeholder="Yeni kategori adı" class="fb-input"><input name="description" placeholder="Kısa açıklama (isteğe bağlı)" class="fb-input"><button type="submit" class="fb-button fb-button-primary">Ekle ↗</button></form><div class="fb-post-list mt-6">@forelse ($categories as $category)<div class="fb-post-card"><span class="fb-feed-index">{{ str_pad((string) $category->id, 2, '0', STR_PAD_LEFT) }}</span><span><h3>{{ $category->name }}</h3><p>{{ $category->posts_count }} yazı · {{ $category->description ?: 'Açıklama eklenmemiş.' }}</p></span><form method="POST" action="{{ route('admin.categories.destroy', $category) }}" onsubmit="return confirm('Bu kategori silinsin mi?')">@csrf @method('DELETE')<button type="submit" class="text-xs text-red-600">Sil</button></form></div>@empty<div class="fb-empty">Henüz kategori yok.</div>@endforelse</div><div class="mt-6">{{ $categories->links() }}</div></div>
@endsection
