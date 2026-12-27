{{-- Yeni ve mevcut duyurunun ortak alanları. $announcement yeni kayıtta null olur. --}}
<div class="fb-field"><label for="title">Başlık</label><input id="title" name="title" value="{{ old('title', $announcement?->title) }}" required maxlength="180" class="fb-input">@error('title')<p class="fb-form-error">{{ $message }}</p>@enderror</div>
<div class="fb-field"><label for="body">Mesaj</label><textarea id="body" name="body" rows="4" required maxlength="5000" class="fb-input resize-y">{{ old('body', $announcement?->body) }}</textarea>@error('body')<p class="fb-form-error">{{ $message }}</p>@enderror</div>
<div class="fb-ops-fields">
    @foreach ([
        ['type', 'Tür', ['info' => 'Bilgi', 'success' => 'Başarı', 'warning' => 'Uyarı'], 'info'],
        ['audience_role', 'Hedef kitle', ['all' => 'Tüm kullanıcılar', 'user' => 'Kullanıcılar', 'content_manager' => 'İçerik yöneticileri', 'admin' => 'Yöneticiler'], 'all'],
        ['display_location', 'Gösterim alanı', ['inbox' => 'Bildirimler', 'banner' => 'Üst bant', 'both' => 'İkisi de'], 'inbox'],
    ] as [$field, $label, $options, $default])
        <div class="fb-field"><label for="{{ $field }}">{{ $label }}</label><select id="{{ $field }}" name="{{ $field }}" class="fb-input">@foreach ($options as $value => $text)<option value="{{ $value }}" @selected(old($field, $announcement?->$field ?? $default) === $value)>{{ $text }}</option>@endforeach</select>@error($field)<p class="fb-form-error">{{ $message }}</p>@enderror</div>
    @endforeach
</div>
<div class="fb-ops-fields">
    <div class="fb-field"><label for="starts_at">Başlangıç <small>boşsa hemen</small></label><input id="starts_at" type="datetime-local" name="starts_at" value="{{ old('starts_at', $announcement?->starts_at?->format('Y-m-d\TH:i')) }}" class="fb-input">@error('starts_at')<p class="fb-form-error">{{ $message }}</p>@enderror</div>
    <div class="fb-field"><label for="ends_at">Bitiş <small>boşsa süresiz</small></label><input id="ends_at" type="datetime-local" name="ends_at" value="{{ old('ends_at', $announcement?->ends_at?->format('Y-m-d\TH:i')) }}" class="fb-input">@error('ends_at')<p class="fb-form-error">{{ $message }}</p>@enderror</div>
</div>
<div class="fb-ops-fields">
    <div class="fb-field"><label for="action_url">Bağlantı <small>isteğe bağlı</small></label><input id="action_url" name="action_url" value="{{ old('action_url', $announcement?->action_url) }}" class="fb-input" placeholder="/feed veya https://…">@error('action_url')<p class="fb-form-error">{{ $message }}</p>@enderror</div>
    <div class="fb-field"><label for="action_text">Bağlantı metni</label><input id="action_text" name="action_text" value="{{ old('action_text', $announcement?->action_text) }}" maxlength="80" class="fb-input" placeholder="Detaya git">@error('action_text')<p class="fb-form-error">{{ $message }}</p>@enderror</div>
</div>
<label class="fb-checkbox"><input type="checkbox" name="push_enabled" value="1" @checked($errors->any() ? old('push_enabled') : $announcement?->push_enabled)> Tarayıcı (push) bildirimi de gönder</label>
