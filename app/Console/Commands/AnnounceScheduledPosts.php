<?php

namespace App\Console\Commands;

use App\Models\Post;
use App\Services\PostPublisher;
use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;

#[Signature('posts:announce-scheduled')]
#[Description('Yayın saati gelen planlanmış yazıları takipçilere ve yazarına bildirir')]
class AnnounceScheduledPosts extends Command
{
    public function handle(PostPublisher $publisher): int
    {
        $announced = 0;

        foreach (Post::query()->published()->where('awaiting_publication', true)->with('author')->get() as $post) {
            $announced += (int) $publisher->notifyIfPublic($post, includeAuthor: true);
        }

        $this->components->info("{$announced} yazı duyuruldu.");

        return self::SUCCESS;
    }
}
