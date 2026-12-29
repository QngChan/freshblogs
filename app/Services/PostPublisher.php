<?php

namespace App\Services;

use App\Models\Post;
use Illuminate\Support\Carbon;

/**
 * Yazının yayın durumunu değiştirir ve takipçilere yazı başına bir kez haber verir.
 */
class PostPublisher
{
    public function __construct(private InboxNotifier $notifier) {}

    /**
     * "scheduled" formdaki bir seçenektir; veritabanında ileri tarihli "published" olarak tutulur.
     */
    public function applyStatus(Post $post, string $status, ?string $publishAt = null): void
    {
        $wasPublic = $post->isPublished();

        if ($wasPublic && ! $post->awaiting_publication) {
            $post->publication_notified_at ??= $post->published_at;
        }

        $post->status = $status === 'scheduled' ? 'published' : $status;
        $post->published_at = match ($status) {
            'scheduled' => Carbon::parse($publishAt),
            'published' => $wasPublic ? $post->published_at : now(),
            default => null,
        };
        $post->awaiting_publication = $status === 'scheduled';
    }

    /**
     * Yazı herkese açıksa takipçileri, zamanlanmış yazıda yazarı da bilgilendirir.
     */
    public function notifyIfPublic(Post $post, bool $includeAuthor = false): bool
    {
        if (! $post->isPublished() || $post->publication_notified_at !== null) {
            return false;
        }

        $post->update(['publication_notified_at' => now(), 'awaiting_publication' => false]);
        $url = route('posts.show', $post);

        $this->notifier->send(
            $post->author,
            $post->author->followers()->pluck('user_id'),
            'post',
            $post->author->name.' yeni bir yazı yayınladı',
            $post->title,
            $url,
            'Yazıyı oku',
        );

        if ($includeAuthor) {
            $this->notifier->send($post->author, [$post->user_id], 'post', 'Planladığın yazı yayında', $post->title, $url, 'Yazıyı aç');
        }

        return true;
    }
}
