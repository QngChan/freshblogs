<?php

namespace App\Services;

use App\Models\SiteSetting;

class CommentModerationService
{
    /**
     * Yapılandırma dosyasındaki ve yönetim panelinden eklenen kelimeleri yorumda arar.
     *
     * @return array<string, string>
     */
    public function matchingCategories(string $body): array
    {
        $rules = config('comment_moderation.terms', []);
        $rules['custom'] = ['label' => 'Yönetici listesi', 'terms' => $this->customTerms()];
        $body = $this->lowercase($body);
        $matches = [];

        foreach ($rules as $category => $rule) {
            foreach ($rule['terms'] as $term) {
                if (preg_match($this->pattern($term), $body)) {
                    $matches[$category] = $rule['label'];
                    break;
                }
            }
        }

        return $matches;
    }

    /**
     * @return array<int, string>
     */
    public function customTerms(): array
    {
        return array_values(array_filter(explode("\n", (string) SiteSetting::value('comment_banned_words', ''))));
    }

    /**
     * Tam kelimeyi arar; sonu * ile biten kelimeler ek almış hâlleriyle de eşleşir.
     */
    private function pattern(string $term): string
    {
        $wildcard = str_ends_with($term, '*');
        $term = preg_quote($this->lowercase(rtrim($term, '*')), '/');
        $term = preg_replace('/\s+/', '[\\s\\p{P}]+', $term);
        $suffix = $wildcard ? '[\\p{L}\\p{N}]*' : '';

        return '/(?<![\\p{L}\\p{N}])'.$term.$suffix.'(?![\\p{L}\\p{N}])/u';
    }

    /**
     * Türkçede İ harfi i, I harfi ı olarak küçülür.
     */
    private function lowercase(string $text): string
    {
        return mb_strtolower(strtr($text, ['İ' => 'i', 'I' => 'ı']));
    }
}
