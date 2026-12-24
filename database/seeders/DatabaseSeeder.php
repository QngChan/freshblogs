<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Post;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;
use RuntimeException;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $seedPassword = env('FRESHBLOGS_SEED_PASSWORD');
        $seedPassword ??= app()->environment('testing') ? Str::random(32) : null;

        if (blank($seedPassword)) {
            throw new RuntimeException('FRESHBLOGS_SEED_PASSWORD .env içinde tanımlanmalıdır.');
        }

        $admin = User::query()->updateOrCreate(['email' => 'admin@freshblogs.test'], [
            'name' => 'Fresh Blogs Admin',
            'password' => $seedPassword,
            'role' => 'admin',
        ]);

        $editor = User::query()->updateOrCreate(['email' => 'editor@freshblogs.test'], [
            'name' => 'Fresh Blogs Editör',
            'password' => $seedPassword,
            'role' => 'content_manager',
        ]);

        $reader = User::query()->updateOrCreate(['email' => 'user@freshblogs.test'], [
            'name' => 'Fresh Blogs Okur',
            'password' => $seedPassword,
        ]);

        $categories = collect([
            ['name' => 'Teknoloji', 'slug' => 'teknoloji'],
            ['name' => 'Tasarım', 'slug' => 'tasarim'],
            ['name' => 'Üretkenlik', 'slug' => 'uretkenlik'],
            ['name' => 'Kariyer', 'slug' => 'kariyer'],
        ])->map(fn (array $category): Category => Category::query()->updateOrCreate(['slug' => $category['slug']], $category));

        if (! Post::query()->exists()) {
            Post::factory(6)->for($editor, 'author')->create()->each(function (Post $post) use ($categories): void {
                $post->categories()->sync([$categories->random()->id]);
            });

            Post::factory(2)->for($reader, 'author')->create()->each(function (Post $post) use ($categories): void {
                $post->categories()->sync([$categories->random()->id]);
            });
        }

        $publishedPosts = Post::query()->where('status', 'published')->get();
        $publishedPosts->each(function (Post $post) use ($reader): void {
            $post->comments()->firstOrCreate(
                ['user_id' => $reader->id],
                ['body' => 'Bu konu üzerine daha fazla örnek görmek isterim.', 'status' => 'visible'],
            );
        });

        $admin->forceFill(['email_verified_at' => now()])->save();
    }
}
