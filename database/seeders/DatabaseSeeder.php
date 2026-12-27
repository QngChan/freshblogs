<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Post;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call(UserSeeder::class);
        $this->seedCategories();
        $this->call(PostSeeder::class);
        $this->seedInteractions();
    }

    private function seedCategories(): void
    {
        $categories = [
            ['Teknoloji', 'teknoloji', 'Yazılım, donanım ve internetin nasıl çalıştığı.'],
            ['Tasarım', 'tasarim', 'Arayüz, renk ve kullanıcı deneyimi.'],
            ['Üretkenlik', 'uretkenlik', 'Odak, alışkanlık ve düzen.'],
            ['Kariyer', 'kariyer', 'Öğrenmek, üretmek ve paylaşmak.'],
        ];

        foreach ($categories as [$name, $slug, $description]) {
            Category::query()->updateOrCreate(['slug' => $slug], ['name' => $name, 'description' => $description]);
        }
    }

    private function seedInteractions(): void
    {
        $users = User::query()->where('email', 'like', '%@freshblogs.test')->orderBy('id')->limit(4)->get();
        $comments = [
            'Çok açık anlatmışsın, özellikle örnekler işime yaradı.',
            'Bunu bir haftadır deniyorum, gerçekten fark ediyor.',
            'Bu konunun devamını da okumak isterim.',
            'Katılmadığım bir nokta var ama düşündürdü, eline sağlık.',
        ];

        Post::query()->published()->orderBy('id')->get()->each(function (Post $post, int $index) use ($users, $comments): void {
            $readers = $users->where('id', '!=', $post->user_id)->values();

            foreach ($readers->take(1 + $index % 3) as $reader) {
                $post->reactions()->updateOrCreate(['user_id' => $reader->id], ['reaction' => 'up']);
            }

            $comment = $post->comments()->firstOrCreate(
                ['user_id' => $readers[$index % $readers->count()]->id, 'parent_id' => null],
                ['body' => $comments[$index % count($comments)], 'status' => 'visible'],
            );

            if ($index % 2 === 0) {
                $post->comments()->firstOrCreate(
                    ['user_id' => $post->user_id, 'parent_id' => $comment->id],
                    ['body' => 'Teşekkürler, yorumun için sevindim!', 'status' => 'visible'],
                );
            }
        });
    }
}
