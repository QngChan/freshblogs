<?php

namespace App\Services;

use App\Models\Post;
use App\Models\PostImage;
use Illuminate\Support\Facades\Storage;

/**
 * Yazılara ait kapak, galeri ve metin içi görsel dosyalarını temizler.
 */
class PostFiles
{
    /**
     * Yazı veritabanından silinmeden hemen önce çağrılır.
     */
    public function deleteAll(Post $post): void
    {
        $this->deleteCover($post);
        $this->deleteInlineImages($post, $post->body);
        Storage::disk('public')->delete([
            ...$post->images()->pluck('path')->all(),
            ...$post->comments()->whereNotNull('gif_path')->pluck('gif_path')->all(),
        ]);
    }

    /**
     * Örnek veride aynı kapağı birden çok yazı kullanabildiği için paylaşılan dosya silinmez.
     */
    public function deleteCover(Post $post): void
    {
        if ($post->cover_image === null || Post::query()->whereKeyNot($post->id)->where('cover_image', $post->cover_image)->exists()) {
            return;
        }

        Storage::disk('public')->delete($post->cover_image);
    }

    public function deleteImage(PostImage $image): void
    {
        Storage::disk('public')->delete($image->path);
        $image->delete();
    }

    /**
     * Eski metinde olup yeni metinde ve başka yazılarda bulunmayan metin içi görselleri siler.
     */
    public function deleteInlineImages(Post $post, string $oldBody, string $newBody = ''): void
    {
        preg_match_all('#posts/inline/[A-Za-z0-9]+\.(?:jpe?g|png|webp|gif)#', $oldBody, $matches);

        foreach (array_unique($matches[0]) as $path) {
            $isStillUsed = str_contains($newBody, $path)
                || Post::query()->whereKeyNot($post->id)->where('body', 'like', "%{$path}%")->exists();

            if (! $isStillUsed) {
                Storage::disk('public')->delete($path);
            }
        }
    }
}
