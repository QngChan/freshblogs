<div class="mt-3" data-giphy-picker>
    <input type="hidden" name="giphy_id" data-giphy-id>
    <button type="button" data-giphy-open data-giphy-api-key="{{ config('services.giphy.api_key') }}" class="fb-button">GIF’i Giphy’den seç <span aria-hidden="true">＋</span></button>
    <div data-giphy-preview class="mt-3 hidden items-center gap-3 border border-[var(--fb-line)] p-2"></div>
    <p data-giphy-error class="fb-form-error mt-2 hidden"></p>
</div>
