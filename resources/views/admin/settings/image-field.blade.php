<div class="fb-field">
    <label for="{{ $field }}">{{ $label }} <small>{{ $hint }}</small></label>
    @if (filled($path))
        <div class="fb-ops-image"><img src="{{ asset('storage/'.$path) }}" alt="Yüklü {{ mb_strtolower($label) }}"><label class="fb-checkbox"><input type="checkbox" name="remove_{{ $field }}" value="1"> Kaldır</label></div>
    @endif
    <input id="{{ $field }}" type="file" name="{{ $field }}" accept="image/png,image/jpeg,image/webp" class="fb-input">
    @error($field)<p class="fb-form-error">{{ $message }}</p>@enderror
</div>
