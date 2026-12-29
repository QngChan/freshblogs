<?php

namespace App\Http\Requests\Admin;

use Closure;
use Illuminate\Foundation\Http\FormRequest;

class AnnouncementRequest extends FormRequest
{
    /**
     * @return array<string, array<int, mixed>>
     */
    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:180'],
            'body' => ['required', 'string', 'max:5000'],
            'type' => ['required', 'in:info,success,warning'],
            'audience_role' => ['nullable', 'in:user,content_manager,admin,all'],
            'display_location' => ['nullable', 'in:inbox,banner,both'],
            'action_url' => ['nullable', 'string', 'max:2048', $this->safeUrl(...)],
            'action_text' => ['nullable', 'string', 'max:80'],
            'starts_at' => ['nullable', 'date'],
            'ends_at' => ['nullable', 'date', $this->filled('starts_at') ? 'after:starts_at' : 'after:now'],
            'push_enabled' => ['nullable', 'boolean'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function attributes(): array
    {
        return [
            'title' => 'başlık', 'body' => 'mesaj', 'type' => 'tür', 'audience_role' => 'hedef kitle',
            'display_location' => 'gösterim alanı', 'action_url' => 'bağlantı', 'action_text' => 'bağlantı metni',
            'starts_at' => 'başlangıç', 'ends_at' => 'bitiş',
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return ['ends_at.after' => 'Bitiş zamanı başlangıçtan (başlangıç boşsa şu andan) sonra olmalı.'];
    }

    /**
     * Doğrulanan alanları kaydedilecek hale getirir.
     *
     * @return array<string, mixed>
     */
    public function announcementData(): array
    {
        $validated = $this->validated();

        return [
            ...$validated,
            'audience_role' => $validated['audience_role'] ?? 'all',
            'display_location' => $validated['display_location'] ?? 'inbox',
            'push_enabled' => $this->boolean('push_enabled'),
        ];
    }

    /**
     * Site içi yol ("/feed") veya http(s) adresi kabul eder; "javascript:" ve "//site" biçimlerini reddeder.
     */
    private function safeUrl(string $attribute, mixed $value, Closure $fail): void
    {
        $isSitePath = preg_match('#^/(?![/\\\\])#', $value) === 1;
        $isWebUrl = preg_match('#^https?://#i', $value) === 1 && filter_var($value, FILTER_VALIDATE_URL) !== false;

        if (! $isSitePath && ! $isWebUrl) {
            $fail('Bağlantı "/" ile başlayan bir site yolu veya http(s) adresi olmalı.');
        }
    }
}
