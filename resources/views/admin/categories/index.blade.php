@extends('layouts.admin')

@section('title', 'Kategoriler · Fresh Blogs')

@section('content')
    <div class="fb-admin-content">
        <header class="fb-page-header"><div><h1 class="fb-page-title">Kategoriler</h1><p class="fb-page-count">{{ $categories->total() }} kategori</p></div></header>

        <form method="POST" action="{{ route('admin.categories.store') }}" class="fb-panel mt-8 grid gap-3 sm:grid-cols-[1fr_1.5fr_auto]">
            @csrf
            <input name="name" required maxlength="80" value="{{ $errors->getBag('category')->any() ? old('name') : '' }}" placeholder="Yeni kategori adı" aria-label="Yeni kategori adı" class="fb-input">
            <input name="description" maxlength="500" value="{{ $errors->getBag('category')->any() ? old('description') : '' }}" placeholder="Kısa açıklama (isteğe bağlı)" aria-label="Kategori açıklaması" class="fb-input">
            <button type="submit" class="fb-button fb-button-primary">Ekle</button>
            @foreach ($errors->getBag('category')->all() as $message)<p class="fb-form-error sm:col-span-3" role="alert">{{ $message }}</p>@endforeach
        </form>

        <div class="fb-post-list mt-6">
            @forelse ($categories as $category)
                @php($hasErrors = $errors->getBag('category'.$category->id)->any())
                <article class="fb-post-card">
                    
                    <div>
                        <h2>{{ $category->name }}</h2>
                        <p>{{ $category->description ?: 'Açıklama eklenmemiş.' }}</p>
                        <div class="fb-row-actions">
                            <a href="{{ route('admin.posts.index', ['category' => $category->id]) }}">{{ $category->posts_count }} yazı</a>
                            <details @if ($hasErrors) open @endif>
                                <summary>Düzenle</summary>
                                <form method="POST" action="{{ route('admin.categories.update', $category) }}">@csrf @method('PUT')<input name="name" required maxlength="80" value="{{ $hasErrors ? old('name') : $category->name }}" aria-label="Kategori adı" class="fb-input"><input name="description" maxlength="500" value="{{ $hasErrors ? old('description') : $category->description }}" placeholder="Açıklama" aria-label="Kategori açıklaması" class="fb-input"><button type="submit" class="fb-button">Kaydet</button></form>
                                @foreach ($errors->getBag('category'.$category->id)->all() as $message)<p class="fb-form-error" role="alert">{{ $message }}</p>@endforeach
                            </details>
                            <form method="POST" action="{{ route('admin.categories.destroy', $category) }}" onsubmit="return confirm('Bu kategori silinsin mi?')">@csrf @method('DELETE')<button type="submit" class="is-danger">Sil</button></form>
                        </div>
                    </div>
                </article>
            @empty
                <div class="fb-empty">Henüz kategori yok.</div>
            @endforelse
        </div>
        <div class="mt-6">{{ $categories->links() }}</div>
    </div>
@endsection
