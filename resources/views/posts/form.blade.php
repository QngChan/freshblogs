@extends('layouts.fresh')

@php
    $editing = $post !== null;
    $currentStatus = $post?->isScheduled() ? 'scheduled' : ($post?->status ?? 'draft');
    $selectedCategories = array_map('intval', (array) old('category_ids', $post?->categories->pluck('id')->all() ?? []));
    $removedImages = array_map('intval', (array) old('remove_images', []));
    $savedOptions = $post?->poll?->options->pluck('label')->all() ?? [];
    $pollOptions = (array) old('poll_options', $savedOptions);
    $hasPoll = filled(old('poll_question', $post?->poll?->question)) || array_filter($pollOptions) !== [];
    $hasSeo = filled(old('meta_title', $post?->meta_title)) || filled(old('meta_description', $post?->meta_description));
    $tools = [
        ['bold', 'B', 'Kalın (Ctrl+B)'],
        ['italic', 'İ', 'Eğik (Ctrl+I)'],
        ['heading', 'H2', 'Bölüm başlığı'],
        ['subheading', 'H3', 'Alt başlık'],
        ['list', '• Liste', 'Madde listesi'],
        ['ordered', '1. Liste', 'Numaralı liste'],
        ['quote', '❝ Alıntı', 'Alıntı'],
        ['code', '</> Kod', 'Kod'],
        ['link', 'Bağlantı', 'Bağlantı ekle (Ctrl+K)'],
    ];
@endphp

@section('title', ($editing ? 'Yazıyı düzenle' : 'Yeni yazı').' · Fresh Blogs')

@section('content')
    <main class="fb-editor-shell">
        <a href="{{ $editing ? route('posts.show', $post) : route('feed') }}" class="fb-reading-back"><x-icon name="arrow-left" /> {{ $editing ? 'Yazıya dön' : 'Yazılara dön' }}</a>
        <header class="mt-8">
            <h1 class="fb-page-title">{{ $editing ? 'Yazıyı düzenle' : 'Yeni yazı' }}</h1>@if ($editing)<p class="fb-page-count">{{ $post->statusLabel() }}</p>@endif
        </header>

        @if ($errors->any())
            <div class="fb-editor-notice is-error" role="alert">
                <div>
                    <strong>Yazı kaydedilmedi.</strong>
                    <ul>@foreach (array_unique($errors->all()) as $message)<li>{{ $message }}</li>@endforeach</ul>
                    <p>Seçtiğin görseller tarayıcı güvenliği nedeniyle sıfırlandı, onları yeniden eklemelisin.</p>
                </div>
            </div>
        @endif

        <div class="fb-editor-notice" data-draft-notice hidden>
            <p>Bu tarayıcıda kaydedilmemiş bir taslak var: <strong data-draft-time></strong></p>
            <div class="flex gap-2">
                <button type="button" class="fb-button fb-button-primary" data-draft-restore>Geri yükle</button>
                <button type="button" class="fb-button" data-draft-discard>Sil</button>
            </div>
        </div>

        <form id="post-editor" method="POST" action="{{ $editing ? route('posts.update', $post) : route('posts.store') }}" enctype="multipart/form-data" class="fb-editor-layout"
            data-preview-url="{{ route('posts.preview') }}" data-upload-url="{{ route('posts.images.store') }}" data-max-bytes="{{ $maxUploadBytes }}" data-max-post-bytes="{{ $maxPostBytes }}"
            data-draft-key="freshblogs-draft-{{ auth()->id() }}-{{ $post?->id ?? 'new' }}" data-last-saved="{{ $lastSavedAt }}" data-has-errors="{{ $errors->any() ? '1' : '' }}">
            @csrf
            @if ($editing) @method('PUT') @endif

            <div class="fb-editor-main">
                <div class="fb-editor-field">
                    <label for="title">Başlık</label>
                    <input id="title" name="title" value="{{ old('title', $post?->title) }}" required maxlength="180" class="fb-editor-input" placeholder="Yazının başlığı" autocomplete="off">
                    @error('title')<p class="fb-form-error">{{ $message }}</p>@enderror
                </div>
                <div class="fb-editor-field">
                    <label for="excerpt">Kısa özet</label>
                    <textarea id="excerpt" name="excerpt" rows="2" maxlength="500" data-count class="fb-editor-textarea" placeholder="Yazının ne hakkında olduğunu bir iki cümleyle anlat.">{{ old('excerpt', $post?->excerpt) }}</textarea>
                    @error('excerpt')<p class="fb-form-error">{{ $message }}</p>@enderror
                </div>
                <div class="fb-editor-field">
                    <label for="body">İçerik</label>
                    <div class="fb-editor-box">
                        <div class="fb-editor-tools" role="toolbar" aria-label="Metin biçimlendirme">
                            @foreach ($tools as [$action, $label, $hint])
                                <button type="button" data-md="{{ $action }}" title="{{ $hint }}" aria-label="{{ $hint }}">{{ $label }}</button>
                            @endforeach
                            <button type="button" data-md="image" title="Görsel yükle ve metne ekle"> Görsel</button>
                            <input type="file" data-inline-image accept="image/jpeg,image/png,image/webp,image/gif" hidden>
                            <button type="button" data-preview-toggle aria-pressed="false" class="ml-auto">Önizleme</button>
                        </div>
                        <textarea id="body" name="body" required maxlength="100000" rows="20" class="fb-editor-textarea fb-editor-textarea-body" placeholder="Yazmaya başla. Biçimlendirme için üstteki düğmeleri kullanabilirsin.">{{ old('body', $post?->body) }}</textarea>
                        <div class="fb-editor-preview" data-preview hidden><div class="fb-reading-content fb-prose" data-preview-content aria-live="polite"></div></div>
                        <div class="fb-editor-statusbar"><span data-editor-stats>0 kelime</span><span data-editor-status role="status"></span></div>
                    </div>
                    @error('body')<p class="fb-form-error">{{ $message }}</p>@enderror
                </div>
            </div>

            <aside class="fb-editor-side" aria-label="Yazı ayarları">
                <section class="fb-editor-card-box">
                    <div class="fb-editor-field">
                        <label for="status">Yayın durumu</label>
                        <select id="status" name="status" class="fb-editor-select">
                            @foreach (['draft' => 'Taslak olarak kaydet', 'published' => $currentStatus === 'published' ? 'Yayında' : 'Hemen yayınla', 'scheduled' => 'İleri tarihe planla', 'archived' => 'Arşivle'] as $value => $label)
                                <option value="{{ $value }}" @selected(old('status', $currentStatus) === $value)>{{ $label }}</option>
                            @endforeach
                        </select>
                        @error('status')<p class="fb-form-error">{{ $message }}</p>@enderror
                    </div>
                    <div class="fb-editor-field mt-4" data-schedule-field @if (old('status', $currentStatus) !== 'scheduled') hidden @endif>
                        <label for="published_at">Yayın tarihi ve saati</label>
                        <input id="published_at" name="published_at" type="datetime-local" value="{{ old('published_at', $post?->isScheduled() ? $post->published_at->format('Y-m-d\TH:i') : '') }}" class="fb-editor-select">
                        <p class="fb-editor-hint">Yazı bu saate kadar gizli kalır, sonra takipçilerine bildirilir.</p>
                    </div>
                    @error('published_at')<p class="fb-form-error mt-2">{{ $message }}</p>@enderror
                </section>

                <section class="fb-editor-card-box">
                    <span class="fb-editor-label">Kategoriler</span>
                    <div class="fb-editor-chips">
                        @foreach ($categories as $category)
                            <label><input type="checkbox" name="category_ids[]" value="{{ $category->id }}" @checked(in_array($category->id, $selectedCategories, true))><span>{{ $category->name }}</span></label>
                        @endforeach
                    </div>
                    @error('category_ids')<p class="fb-form-error mt-2">{{ $message }}</p>@enderror
                    @error('category_ids.*')<p class="fb-form-error mt-2">{{ $message }}</p>@enderror
                    @if (auth()->user()->canManageContent())
                        <input name="new_category" value="{{ old('new_category') }}" maxlength="80" class="fb-editor-select mt-3" placeholder=" Yeni kategori adı" aria-label="Yeni kategori adı">
                        @error('new_category')<p class="fb-form-error mt-2">{{ $message }}</p>@enderror
                    @endif
                </section>

                <section class="fb-editor-card-box fb-editor-field">
                    <label for="tags">Etiketler</label>
                    <input id="tags" name="tags" value="{{ old('tags', $post?->tags->pluck('name')->join(', ')) }}" maxlength="500" class="fb-editor-select" placeholder="laravel, tasarım, odak" autocomplete="off">
                    <p class="fb-editor-hint">Virgülle ayır, en fazla 10 etiket.</p>
                    @if ($popularTags->isNotEmpty())
                        <div class="fb-editor-suggestions">@foreach ($popularTags as $tag)<button type="button" data-tag="{{ $tag }}">#{{ $tag }}</button>@endforeach</div>
                    @endif
                    @error('tags')<p class="fb-form-error">{{ $message }}</p>@enderror
                </section>

                <section class="fb-editor-card-box">
                    <span class="fb-editor-label">Kapak görseli</span>
                    <img data-cover-preview src="{{ $post?->cover_image ? \Illuminate\Support\Facades\Storage::url($post->cover_image) : '' }}" alt="Kapak önizlemesi" class="fb-editor-cover" @if (! $post?->cover_image) hidden @endif>
                    <label class="fb-editor-file"><input id="cover_image" name="cover_image" type="file" accept="image/jpeg,image/png,image/webp,image/gif"><span data-file-label data-empty="{{ $post?->cover_image ? 'Kapağı değiştir' : 'Kapak seç' }}">{{ $post?->cover_image ? 'Kapağı değiştir' : 'Kapak seç' }}</span></label>
                    @if ($post?->cover_image)
                        <label class="fb-checkbox mt-3 text-xs"><input type="checkbox" name="remove_cover" value="1" @checked(old('remove_cover'))> Mevcut kapağı kaldır</label>
                    @endif
                    <p class="fb-editor-hint mt-2">JPG, PNG, WebP veya GIF; en fazla {{ round($maxUploadBytes / 1048576, 1) }} MB.</p>
                    @error('cover_image')<p class="fb-form-error mt-2">{{ $message }}</p>@enderror
                </section>

                <section class="fb-editor-card-box">
                    <span class="fb-editor-label">Yazı galerisi</span>
                    @if ($post?->images->isNotEmpty())
                        <div class="fb-editor-gallery">
                            @foreach ($post->images as $image)
                                <label title="Kaldırmak için işaretle"><img src="{{ \Illuminate\Support\Facades\Storage::url($image->path) }}" alt="{{ $loop->iteration }}. yazı görseli" loading="lazy"><span><input type="checkbox" name="remove_images[]" value="{{ $image->id }}" @checked(in_array($image->id, $removedImages, true))> Kaldır</span></label>
                            @endforeach
                        </div>
                    @endif
                    <label class="fb-editor-file"><input id="images" name="images[]" type="file" multiple accept="image/jpeg,image/png,image/webp,image/gif"><span data-file-label data-empty="Görselleri seç">Görselleri seç</span></label>
                    <p class="fb-editor-hint mt-2">Yazının üstünde galeri olarak görünür. Tek seferde en fazla 10 dosya.</p>
                    @error('images')<p class="fb-form-error mt-2">{{ $message }}</p>@enderror
                    @error('images.*')<p class="fb-form-error mt-2">{{ $message }}</p>@enderror
                </section>

                <details class="fb-editor-card-box" @if ($hasPoll) open @endif>
                    <summary>Anket</summary>
                    <input name="poll_question" value="{{ old('poll_question', $post?->poll?->question) }}" maxlength="255" placeholder="Okurlarına ne sormak istersin?" aria-label="Anket sorusu" class="fb-editor-select mt-3">
                    @error('poll_question')<p class="fb-form-error mt-2">{{ $message }}</p>@enderror
                    @foreach (range(0, 4) as $index)
                        <input name="poll_options[]" value="{{ $pollOptions[$index] ?? '' }}" maxlength="180" placeholder="{{ $index + 1 }}. seçenek{{ $index > 1 ? ' (isteğe bağlı)' : '' }}" aria-label="{{ $index + 1 }}. anket seçeneği" class="fb-editor-select mt-2">
                    @endforeach
                    @error('poll_options')<p class="fb-form-error mt-2">{{ $message }}</p>@enderror
                    @error('poll_options.*')<p class="fb-form-error mt-2">{{ $message }}</p>@enderror
                    <p class="fb-editor-hint mt-2">{{ $editing ? 'Metnini değiştirdiğin seçeneğin oyları sıfırlanır. Anketi kaldırmak için tüm alanları boşalt.' : 'Bir soru ve en az iki seçenek gir.' }}</p>
                </details>

                <details class="fb-editor-card-box" @if ($hasSeo || $errors->hasAny(['meta_title', 'meta_description'])) open @endif>
                    <summary>Arama motoru görünümü</summary>
                    <div class="fb-editor-field mt-3">
                        <label for="meta_title">SEO başlığı</label>
                        <input id="meta_title" name="meta_title" value="{{ old('meta_title', $post?->meta_title) }}" maxlength="70" data-count class="fb-editor-select" placeholder="Boşsa yazı başlığı kullanılır">
                        @error('meta_title')<p class="fb-form-error">{{ $message }}</p>@enderror
                    </div>
                    <div class="fb-editor-field mt-3">
                        <label for="meta_description">SEO açıklaması</label>
                        <textarea id="meta_description" name="meta_description" rows="3" maxlength="160" data-count class="fb-editor-select py-2" placeholder="Boşsa kısa özet kullanılır">{{ old('meta_description', $post?->meta_description) }}</textarea>
                        @error('meta_description')<p class="fb-form-error">{{ $message }}</p>@enderror
                    </div>
                </details>
            </aside>

            <div class="fb-editor-actions">
                @if ($editing)
                    <button type="submit" form="delete-post" class="fb-button fb-button-danger mr-auto">Yazıyı sil</button>
                    <a href="{{ route('posts.show', ['post' => $post, 'preview' => 1]) }}" target="_blank" rel="noopener" class="fb-button">Kayıtlı hâlini gör</a>
                @endif
                <a href="{{ $editing ? route('posts.show', $post) : route('feed') }}" class="fb-button">Vazgeç</a>
                <button type="submit" class="fb-button fb-button-primary">{{ $editing ? 'Güncelle' : 'Yazıyı kaydet' }}</button>
            </div>
        </form>

        @if ($editing)
            <form id="delete-post" method="POST" action="{{ route('posts.destroy', $post) }}" onsubmit="return confirm('Bu yazı yorumları ve görselleriyle birlikte kalıcı olarak silinsin mi?')">@csrf @method('DELETE')</form>
        @endif
    </main>
@endsection

@push('scripts')
    @vite('resources/js/features/post-editor.js')
@endpush
