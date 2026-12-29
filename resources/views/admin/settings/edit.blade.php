@extends('layouts.admin')

@section('title', 'Site ayarları · Fresh Blogs')

@section('content')
    <div class="fb-admin-content">
        <header class="fb-page-header"><div><h1 class="fb-page-title">Site ayarları</h1></div></header>
        <form method="POST" action="{{ route('admin.settings.update') }}" enctype="multipart/form-data" class="fb-ops-settings">
            @csrf @method('PUT')
            <fieldset class="fb-settings-panel fb-form">
                <legend>Kimlik</legend>
                @foreach ([['site_name', 'Site adı', 'text', 80, true], ['site_tagline', 'Slogan', 'text', 180, true], ['contact_email', 'İletişim e-postası', 'email', 180, false]] as [$key, $label, $type, $max, $required])
                    <div class="fb-field"><label for="{{ $key }}">{{ $label }}</label><input id="{{ $key }}" type="{{ $type }}" name="{{ $key }}" value="{{ old($key, $settings[$key]) }}" maxlength="{{ $max }}" @required($required) class="fb-input">@error($key)<p class="fb-form-error">{{ $message }}</p>@enderror</div>
                @endforeach
                @include('admin.settings.image-field', ['field' => 'logo', 'path' => $settings['logo_path'], 'label' => 'Logo', 'hint' => 'PNG, JPG veya WebP · en fazla 2 MB'])
            </fieldset>
            <fieldset class="fb-settings-panel fb-form">
                <legend>Arama motoru ve paylaşım</legend>
                <div class="fb-field"><label for="meta_description">Açıklama <small>arama sonuçlarında görünür</small></label><textarea id="meta_description" name="meta_description" rows="3" maxlength="300" class="fb-input resize-y">{{ old('meta_description', $settings['meta_description']) }}</textarea>@error('meta_description')<p class="fb-form-error">{{ $message }}</p>@enderror</div>
                @include('admin.settings.image-field', ['field' => 'og_image', 'path' => $settings['og_image_path'], 'label' => 'Paylaşım görseli', 'hint' => 'Önerilen 1200×630 · en fazla 4 MB'])
            </fieldset>
            <fieldset class="fb-settings-panel fb-form">
                <legend>Hakkımızda sayfası</legend>
                <p class="fb-ops-muted">Boş bırakılan alanlarda sitenin hazır metni gösterilir.</p>
                <div class="fb-field"><label for="about_title">Başlık</label><input id="about_title" name="about_title" value="{{ old('about_title', $settings['about_title']) }}" maxlength="180" class="fb-input">@error('about_title')<p class="fb-form-error">{{ $message }}</p>@enderror</div>
                <div class="fb-field"><label for="about_intro">Giriş</label><textarea id="about_intro" name="about_intro" rows="3" maxlength="600" class="fb-input resize-y">{{ old('about_intro', $settings['about_intro']) }}</textarea>@error('about_intro')<p class="fb-form-error">{{ $message }}</p>@enderror</div>
                <div class="fb-field"><label for="about_content">Metin</label><textarea id="about_content" name="about_content" rows="8" maxlength="20000" class="fb-input resize-y">{{ old('about_content', $settings['about_content']) }}</textarea>@error('about_content')<p class="fb-form-error">{{ $message }}</p>@enderror</div>
            </fieldset>
            <fieldset class="fb-settings-panel fb-form">
                <legend>Bakım modu</legend>
                <label class="fb-checkbox"><input type="checkbox" name="maintenance_mode" value="1" @checked($errors->any() ? old('maintenance_mode') : $settings['maintenance_mode'])><span><strong>Siteyi bakıma al</strong><br>Ziyaretçiler ve üyeler bakım ekranını görür (HTTP 503). Yönetim ekibi ve giriş sayfası açık kalır.</span></label>
            </fieldset>
            <button type="submit" class="fb-button fb-button-primary w-fit">Ayarları kaydet</button>
        </form>
    </div>
@endsection
