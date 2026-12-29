<?php

namespace App\Services;

use App\Models\Post;
use Illuminate\Console\OutputStyle;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\Process\Process;

class DemoCoverDownloader
{
    /**
     * Download and convert internet images for a bounded set of posts.
     *
     * @param  Collection<int, Post>  $posts
     */
    public function downloadForPosts(Collection $posts, int $limit, OutputStyle $output): int
    {
        $this->ensureImageMagickIsAvailable();
        Storage::disk('public')->makeDirectory('posts/covers');
        $sourceUrls = $this->sourceUrls();
        $downloaded = 0;

        foreach ($posts->take($limit) as $post) {
            $relativePath = 'posts/covers/demo-'.$post->id.'.webp';

            if ($post->cover_image === $relativePath && Storage::disk('public')->exists($relativePath)) {
                $downloaded++;

                continue;
            }

            $sourcePath = $this->getSourcePath($post->id % count($sourceUrls), $sourceUrls);

            if ($sourcePath === null) {
                $output->writeln('<comment>Kapak kaynağı atlandı: post #'.$post->id.'</comment>');

                continue;
            }

            $destinationPath = Storage::disk('public')->path($relativePath);
            $process = new Process(['magick', $sourcePath, '-auto-orient', '-strip', '-quality', '82', $destinationPath]);
            $process->setTimeout(60);
            $process->run();

            if (! $process->isSuccessful() || ! is_file($destinationPath)) {
                $output->writeln('<comment>WebP dönüşümü başarısız: post #'.$post->id.'</comment>');

                continue;
            }

            $post->update(['cover_image' => $relativePath]);
            $downloaded++;
            $output->writeln('<info>Kapak hazır: '.$downloaded.'</info>');
        }

        return $downloaded;
    }

    private function ensureImageMagickIsAvailable(): void
    {
        $process = new Process(['magick', '-version']);
        $process->setTimeout(10);
        $process->run();

        if (! $process->isSuccessful()) {
            throw new \RuntimeException('WebP dönüşümü için ImageMagick (magick) gerekli.');
        }
    }

    /** @param array<int, string> $sourceUrls */
    private function getSourcePath(int $sourceIndex, array $sourceUrls): ?string
    {
        $relativePath = 'demo-cover-sources/source-'.$sourceIndex.'.jpg';
        $disk = Storage::disk('local');

        if ($disk->exists($relativePath)) {
            return $disk->path($relativePath);
        }

        try {
            $response = Http::withHeaders(['User-Agent' => 'FreshBlogs demo data generator'])
                ->connectTimeout(5)
                ->timeout(30)
                ->retry([200, 500], 2)
                ->get($sourceUrls[$sourceIndex]);

            if (! $response->successful() || $response->body() === '') {
                return null;
            }

            $disk->makeDirectory('demo-cover-sources');
            $disk->put($relativePath, $response->body());

            return $disk->path($relativePath);
        } catch (\Throwable) {
            return null;
        }
    }

    /** @return array<int, string> */
    private function sourceUrls(): array
    {
        $photos = [
            '1518770660439-4636190af475', '1498050108023-c5249f4df085', '1550751827-4bd374c3f58b',
            '1516321318423-f06f85e504b3', '1531297484001-80022131f5a1', '1558655146-9f40138edfeb',
            '1519389950473-47ba0277781c', '1517245386807-bb43f82c33c4', '1552664730-d307ca884978',
            '1451187580459-43490279c0fa', '1504384308090-c894fdcc538d', '1497366754035-f200968a6e72',
            '1556761175-b413da4baf72', '1523726491678-bf852e717f6a', '1524758631624-e2822e304c36',
            '1522542550221-31fd19575a2d', '1553877522-43269d4ea984', '1454165804606-c3d57bc86b40',
            '1460925895917-afdab827c52f', '1551288049-bebda4e38f71', '1555066931-4365d14bab8c',
            '1516321497487-e288fb19713f', '1521737711867-e3b97375f902', '1517245386807-bb43f82c33c4',
        ];

        return array_map(
            fn (string $photo): string => 'https://images.unsplash.com/photo-'.$photo.'?auto=format&fit=crop&w=1600&q=82',
            $photos,
        );
    }
}
