<div class="mt-3" data-giphy-picker>
    <input type="hidden" name="giphy_id" data-giphy-id>
    <button type="button" data-giphy-open data-giphy-api-key="{{ config('services.giphy.api_key') }}" class="inline-flex min-h-10 items-center gap-2 rounded-full border border-black/10 px-4 py-2 text-xs font-semibold transition hover:border-[#0b6e4f] hover:text-[#0b6e4f]">GIF'i Giphy'den seç</button>
    <div data-giphy-preview class="mt-3 hidden items-center gap-3 rounded-2xl bg-black/5 p-2"></div>
    <p data-giphy-error class="mt-2 hidden text-xs text-red-600"></p>
</div>
