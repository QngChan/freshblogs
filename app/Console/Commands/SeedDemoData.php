<?php

namespace App\Console\Commands;

use App\Models\Post;
use App\Services\DemoCoverDownloader;
use Database\Seeders\DemoDataSeeder;
use Illuminate\Console\Command;

class SeedDemoData extends Command
{
    protected $signature = 'demo:seed
        {--fresh : Remove existing demo records before creating them}
        {--users=1000 : Number of demo users}
        {--posts=1000 : Number of demo posts}
        {--comments=5000 : Number of top-level comments}
        {--replies=5000 : Number of replies}
        {--covers=500 : Number of post covers to download}
        {--skip-covers : Do not download external cover images}
        {--covers-only : Download covers for existing demo posts without recreating database records}';

    protected $description = 'Create the Fresh Blogs demo dataset';

    public function handle(DemoDataSeeder $seeder, DemoCoverDownloader $coverDownloader): int
    {
        if ($this->option('covers-only')) {
            $posts = Post::query()->where('slug', 'like', 'demo-post-%')->orderBy('id')->get();

            if ($posts->isEmpty()) {
                $this->components->error('Demo post bulunamadı. Önce demo:seed çalıştır.');

                return self::FAILURE;
            }

            $downloaded = $coverDownloader->downloadForPosts($posts, (int) $this->option('covers'), $this->output);
            $this->components->info(sprintf('%d WebP kapak hazırlandı.', $downloaded));

            return self::SUCCESS;
        }

        if (! $this->option('fresh') && Post::query()->where('slug', 'like', 'demo-post-%')->exists()) {
            $this->components->error('Demo verisi zaten var. Yeniden üretmek için --fresh kullan.');

            return self::FAILURE;
        }

        $this->components->info('Fresh Blogs demo verisi oluşturuluyor...');
        $posts = $seeder->seed([
            'users' => (int) $this->option('users'),
            'posts' => (int) $this->option('posts'),
            'comments' => (int) $this->option('comments'),
            'replies' => (int) $this->option('replies'),
        ], (bool) $this->option('fresh'));

        $this->components->info(sprintf('%d kullanıcı, %d post, %d yorum ve %d yanıt hazırlandı.', (int) $this->option('users'), $posts->count(), (int) $this->option('comments'), (int) $this->option('replies')));

        if (! $this->option('skip-covers') && (int) $this->option('covers') > 0) {
            $downloaded = $coverDownloader->downloadForPosts($posts, (int) $this->option('covers'), $this->output);
            $this->components->info(sprintf('%d WebP kapak indirildi.', $downloaded));
        }

        $this->components->info('Demo verisi tamamlandı. Demo kullanıcı parolası: '.config('freshblogs.demo_password'));

        return self::SUCCESS;
    }
}
