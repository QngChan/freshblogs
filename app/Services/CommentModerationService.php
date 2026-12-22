<?php

namespace App\Services;

class CommentModerationService
{
    /**
     * @return array<string, string>
     */
    public function matchingCategories(string $body): array
    {
        $matches = [];

        foreach (config('comment_moderation.terms', []) as $category => $rule) {
            foreach ($rule['terms'] as $term) {
                $wildcard = str_ends_with($term, '*');
                $term = $wildcard ? substr($term, 0, -1) : $term;
                $term = preg_quote($term, '/');
                $term = preg_replace('/\s+/', '[\\s\\p{P}]+', $term);
                $suffix = $wildcard ? '[\\p{L}\\p{N}]*' : '';
                $pattern = '/(?<![\\p{L}\\p{N}])'.$term.$suffix.'(?![\\p{L}\\p{N}])/iu';

                if (preg_match($pattern, $body)) {
                    $matches[$category] = $rule['label'];
                    break;
                }
            }
        }

        return $matches;
    }
}
