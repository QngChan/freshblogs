<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Comment;
use App\Models\Post;
use App\Models\PostReaction;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use RuntimeException;

/**
 * Creates a sizable Turkish demo dataset without changing the normal seed flow.
 */
class DemoDataSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * @param  array{users?: int, posts?: int, comments?: int, replies?: int}  $options
     * @return Collection<int, Post>
     */
    public function seed(array $options = [], bool $fresh = false): Collection
    {
        $counts = [
            'users' => max(1, (int) ($options['users'] ?? 1000)),
            'posts' => max(1, (int) ($options['posts'] ?? 1000)),
            'comments' => max(0, (int) ($options['comments'] ?? 5000)),
            'replies' => max(0, (int) ($options['replies'] ?? 5000)),
        ];

        if ($fresh) {
            $this->removeExistingDemoData();
        }

        $users = $this->createUsers($counts['users']);
        $categories = $this->createCategories();
        $posts = $this->createPosts($counts['posts'], $users, $categories);

        $this->createPostReactions($posts, $users->modelKeys());
        $comments = $this->createComments($counts['comments'], $posts, $users->modelKeys());
        $this->createReplies($counts['replies'], $comments, $users->modelKeys());

        return $posts;
    }

    /** @return Collection<int, User> */
    private function createUsers(int $count): Collection
    {
        $seedPassword = env('FRESHBLOGS_DEMO_PASSWORD') ?: env('FRESHBLOGS_SEED_PASSWORD');
        $seedPassword ??= app()->environment('testing') ? Str::random(32) : null;

        if (blank($seedPassword)) {
            throw new RuntimeException('FRESHBLOGS_DEMO_PASSWORD veya FRESHBLOGS_SEED_PASSWORD .env içinde tanımlanmalıdır.');
        }

        $password = Hash::make($seedPassword);
        $users = collect();

        for ($index = 1; $index <= $count; $index++) {
            $users->push(User::query()->updateOrCreate(
                ['email' => sprintf('demo.%04d@freshblogs.test', $index)],
                [
                    'name' => fake()->name(),
                    'password' => $password,
                    'role' => 'user',
                    'email_verified_at' => now(),
                ],
            ));
        }

        return new Collection($users->all());
    }

    /** @return Collection<int, Category> */
    private function createCategories(): Collection
    {
        $definitions = [
            ['name' => 'Teknoloji', 'slug' => 'demo-teknoloji'],
            ['name' => 'Tasarım', 'slug' => 'demo-tasarim'],
            ['name' => 'Üretkenlik', 'slug' => 'demo-uretkenlik'],
            ['name' => 'Yapay Zeka', 'slug' => 'demo-yapay-zeka'],
            ['name' => 'Kariyer', 'slug' => 'demo-kariyer'],
            ['name' => 'Girişimcilik', 'slug' => 'demo-girisimcilik'],
            ['name' => 'Dijital Kültür', 'slug' => 'demo-dijital-kultur'],
            ['name' => 'Veri', 'slug' => 'demo-veri'],
            ['name' => 'Kodlama', 'slug' => 'demo-kodlama'],
            ['name' => 'Öğrenme', 'slug' => 'demo-ogrenme'],
        ];

        return new Collection(collect($definitions)->map(fn (array $definition): Category => Category::query()->updateOrCreate(
            ['slug' => $definition['slug']],
            ['name' => $definition['name'], 'description' => $definition['name'].' üzerine Fresh Blogs demo yazıları.'],
        ))->all());
    }

    /** @param Collection<int, User> $users @param Collection<int, Category> $categories @return Collection<int, Post> */
    private function createPosts(int $count, Collection $users, Collection $categories): Collection
    {
        $topics = $this->contentCatalog();
        $posts = collect();
        $categoryRows = [];
        $userIds = $users->modelKeys();
        $categoryIds = $categories->modelKeys();

        for ($index = 1; $index <= $count; $index++) {
            $topic = $topics[($index - 1) % count($topics)];
            $sequence = str_pad((string) $index, 4, '0', STR_PAD_LEFT);
            $title = $topic['title'].' — '.$topic['angle'].' #'.$sequence;
            $views = random_int(50, 1800) + ($index <= max(1, (int) ($count * 0.1)) ? random_int(5000, 25000) : 0);
            $post = Post::query()->create([
                'user_id' => $userIds[($index - 1) % count($userIds)],
                'title' => $title,
                'slug' => 'demo-post-'.$sequence,
                'excerpt' => $topic['excerpt'],
                'body' => $topic['body'].'\n\n'.$this->closingParagraph($topic['angle']),
                'status' => 'published',
                'published_at' => now()->subDays(random_int(1, 365)),
                'read_time_minutes' => random_int(4, 14),
                'views' => $views,
            ]);

            $posts->push($post);
            $categoryRows[] = ['post_id' => $post->id, 'category_id' => $categoryIds[($index - 1) % count($categoryIds)]];

            if (count($categoryRows) === 100) {
                DB::table('post_category')->insert($categoryRows);
                $categoryRows = [];
            }
        }

        if ($categoryRows !== []) {
            DB::table('post_category')->insert($categoryRows);
        }

        return new Collection($posts->all());
    }

    /** @param Collection<int, Post> $posts @param array<int, int> $userIds */
    private function createPostReactions(Collection $posts, array $userIds): void
    {
        $reactionRows = [];

        foreach ($posts as $post) {
            $likeCount = min(count($userIds), max(1, intdiv($post->views, random_int(30, 70))));
            $likerIds = array_rand(array_flip($userIds), $likeCount);
            $likerIds = is_array($likerIds) ? $likerIds : [$likerIds];

            foreach ($likerIds as $userId) {
                $reactionRows[] = [
                    'post_id' => $post->id,
                    'user_id' => $userId,
                    'reaction' => 'up',
                    'created_at' => now()->subDays(random_int(0, 180)),
                    'updated_at' => now(),
                ];
            }

            if (count($reactionRows) >= 1000) {
                PostReaction::query()->insert($reactionRows);
                $reactionRows = [];
            }
        }

        if ($reactionRows !== []) {
            PostReaction::query()->insert($reactionRows);
        }
    }

    /** @param Collection<int, Post> $posts @param array<int, int> $userIds @return Collection<int, Comment> */
    private function createComments(int $count, Collection $posts, array $userIds): Collection
    {
        $comments = collect();
        $weights = $posts->map(fn (Post $post): int => max(1, $post->views + random_int(1, 500)))->all();

        for ($index = 1; $index <= $count; $index++) {
            $post = $this->weightedPost($posts, $weights);
            $comments->push(Comment::query()->create([
                'post_id' => $post->id,
                'user_id' => $userIds[array_rand($userIds)],
                'body' => $this->commentBody($index),
                'status' => 'visible',
                'created_at' => now()->subDays(random_int(0, 180)),
                'updated_at' => now(),
            ]));
        }

        return new Collection($comments->all());
    }

    /** @param Collection<int, Comment> $comments @param array<int, int> $userIds */
    private function createReplies(int $count, Collection $comments, array $userIds): void
    {
        if ($comments->isEmpty()) {
            return;
        }

        for ($index = 1; $index <= $count; $index++) {
            $parent = $comments->random();
            Comment::query()->create([
                'post_id' => $parent->post_id,
                'user_id' => $userIds[array_rand($userIds)],
                'parent_id' => $parent->id,
                'body' => $this->replyBody($index),
                'status' => 'visible',
                'created_at' => now()->subDays(random_int(0, 120)),
                'updated_at' => now(),
            ]);
        }
    }

    /** @param Collection<int, Post> $posts @param array<int, int> $weights */
    private function weightedPost(Collection $posts, array $weights): Post
    {
        $target = random_int(1, array_sum($weights));
        $total = 0;

        foreach ($posts as $index => $post) {
            $total += $weights[$index];

            if ($target <= $total) {
                return $post;
            }
        }

        return $posts->last();
    }

    private function removeExistingDemoData(): void
    {
        $demoUserIds = User::query()->where('email', 'like', 'demo.%@freshblogs.test')->pluck('id');
        $demoPosts = Post::query()->where('slug', 'like', 'demo-post-%')->get(['id', 'cover_image']);

        foreach ($demoPosts as $post) {
            if ($post->cover_image !== null) {
                @unlink(storage_path('app/public/'.$post->cover_image));
            }
        }

        Post::query()->whereIn('id', $demoPosts->modelKeys())->delete();
        User::query()->whereIn('id', $demoUserIds)->delete();
        Category::query()->where('slug', 'like', 'demo-%')->delete();
    }

    /** @return array<int, array{title: string, angle: string, excerpt: string, body: string}> */
    private function contentCatalog(): array
    {
        return [
            ['title' => 'Daha sakin bir dijital çalışma masası', 'angle' => 'odaklanmayı artıran küçük adımlar', 'excerpt' => 'Bildirimleri azaltmak, dosyaları sadeleştirmek ve güne tek bir niyetle başlamak için uygulanabilir bir yöntem.', 'body' => 'Dijital çalışma alanı büyüdükçe verim artmıyor; çoğu zaman yalnızca karar sayısı artıyor. İyi bir masaüstü, hangi uygulamayı açacağınızı düşündürmek yerine doğrudan işe başlamanızı sağlar.\n\nİlk adım, gün içinde gerçekten kullandığınız araçları görünür bırakmak. Geri kalan uygulamaları silmek zorunda değilsiniz; onları ana ekrandan uzaklaştırmak bile zihinsel gürültüyü azaltır.'],
            ['title' => 'Yapay zekâ ile araştırma yaparken kaynak disiplini', 'angle' => 'hız ile doğruluğu aynı anda korumak', 'excerpt' => 'Yapay zekâ araçlarının araştırma sürecini hızlandırdığı bir dönemde kaynak kontrolünü kaybetmemek için pratik bir kontrol listesi.', 'body' => 'Yapay zekâ iyi bir araştırma asistanı olabilir ama kaynak değildir. Bir iddia, tarih veya sayı önemliyse ilk cevabı son cevap kabul etmemek gerekir. Önce iddiayı küçük parçalara ayırın, sonra her parçayı bağımsız bir kaynaktan doğrulayın.\n\nBu yaklaşım yalnızca hatayı azaltmaz; aynı zamanda okuduğunuz konuyu daha iyi anlamanızı sağlar. Araçtan aldığınız özetin yerine kendi notunuzu üretmek, araştırmayı pasif bir kopyalama işinden çıkarır.'],
            ['title' => 'Küçük ekiplerde tasarım kararlarını görünür kılmak', 'angle' => 'toplantı sayısını azaltan tasarım notları', 'excerpt' => 'Bir tasarım kararının neden alındığını kaydetmek, ekibin aynı tartışmaya tekrar tekrar dönmesini engeller.', 'body' => 'Tasarım dosyası tek başına kararın tamamını anlatmaz. Bir bileşenin neden o şekilde yapıldığını, hangi alternatiflerin elendiğini ve kararın hangi varsayıma dayandığını da saklamak gerekir.\n\nKısa karar notları burada güçlü bir araçtır. Her notun bir başlığı, bağlamı, seçilen çözümü ve ileride değişebilecek varsayımları olursa yeni ekip üyeleri projeye daha hızlı katılır.'],
            ['title' => 'Kişisel bilgi yönetiminde arama yerine bağlantı kurmak', 'angle' => 'notları yaşayan bir sisteme dönüştürmek', 'excerpt' => 'Notları yalnızca saklamak yerine birbirine bağlamak, uzun vadede daha iyi düşünme ve hatırlama alışkanlığı oluşturur.', 'body' => 'Çok sayıda not biriktirmek bilgi yönetimi değildir. Asıl değer, yeni bir fikirle eski bir gözlem arasında bağlantı kurabildiğinizde ortaya çıkar. Bu yüzden her notun tek başına mükemmel olmasına değil, başka notlara açılan bir kapı olmasına odaklanın.\n\nHaftada bir kez eski notlara dönüp üç yeni bağlantı aramak bile sistemi canlı tutmaya yeter.'],
            ['title' => 'Veri görselleştirmede doğru soruyu seçmek', 'angle' => 'güzel grafiklerden önce anlamlı karşılaştırmalar', 'excerpt' => 'Bir grafiğin estetik olması yetmez; izleyicinin hangi karşılaştırmayı yapmasını istediğini de açıkça söylemelidir.', 'body' => 'Veri görselleştirmeye grafik türü seçerek başlamak sık yapılan bir hatadır. Önce soruyu yazmak, sonra karşılaştırılacak değişkenleri ve zaman aralığını belirlemek gerekir.\n\nİyi bir grafik, verinin tamamını göstermeye çalışmaz. Kararı etkileyecek sinyali öne çıkarır, gürültüyü azaltır ve okurun bir sonraki sorusunu kolaylaştırır.'],
            ['title' => 'Yeni bir teknoloji öğrenirken proje seçme rehberi', 'angle' => 'tutorial tüketmekten üretmeye geçmek', 'excerpt' => 'Bir teknoloji hakkında daha çok video izlemek yerine küçük ama tamamlanabilir bir proje seçmek öğrenmeyi hızlandırır.', 'body' => 'Öğrenme planlarının çoğu konu listeleriyle başlar ve hiçbir zaman bitmeyen bir hazırlığa dönüşür. Bunun yerine sonucu görülebilen küçük bir proje seçin. Proje, tek bir problemi çözmeli ve bir hafta içinde ilk sürümüne ulaşabilmeli.\n\nİlk sürümün eksik olması başarısızlık değil, geri bildirim üretmesidir. Her turda yalnızca bir beceriyi geliştirmek ilerlemeyi ölçülebilir hale getirir.'],
            ['title' => 'Uzaktan çalışmada görünür iletişim kurmak', 'angle' => 'daha fazla toplantı yerine daha iyi bağlam', 'excerpt' => 'Uzaktan ekiplerde iletişim eksikliğini toplantı sayısını artırarak değil, kararları ve beklentileri görünür kılarak çözmek mümkün.', 'body' => 'Uzaktan çalışmanın en zor tarafı işin kendisi değil, bağlamın kaybolmasıdır. Bir görevin neden önemli olduğu, ne zaman tamamlanacağı ve kimin karar vereceği açık değilse en iyi araçlar bile işe yaramaz.\n\nKısa durum notları, yazılı kararlar ve net teslim tanımları ekipte güven oluşturur. İyi yazılmış bir mesaj çoğu zaman yarım saatlik bir toplantının yerini alabilir.'],
            ['title' => 'Açık kaynak projeye ilk katkıyı yapmak', 'angle' => 'çekingenliği azaltan küçük katkılar', 'excerpt' => 'Açık kaynak dünyasına girmek için büyük bir özellik yazmanız gerekmez; iyi bir dokümantasyon düzeltmesi de değerli bir başlangıçtır.', 'body' => 'Açık kaynak katkısı yalnızca kod yazmak değildir. Kurulum adımlarını düzeltmek, hatayı yeniden üretmek, örnek eklemek veya bir kullanıcı sorusunu yanıtlamak projenin kalitesini artırır.\n\nİlk katkıyı seçerken aktif, yönergeleri anlaşılır ve küçük sorunları etiketlenmiş bir depo tercih edin. Küçük bir katkıyı tamamlamak, daha büyük görevler için gerekli güveni kazandırır.'],
        ];
    }

    private function closingParagraph(string $angle): string
    {
        return 'Bu yaklaşımın değeri, tek seferde kusursuz sonuç vermesinde değil; '.$angle.' için tekrar edilebilir bir ritim oluşturmasında yatıyor. Küçük bir deneme yapın, sonucu gözlemleyin ve bir sonraki turda yalnızca bir şeyi iyileştirin.';
    }

    private function commentBody(int $index): string
    {
        $bodies = [
            'Bu yazıdaki yaklaşımı kendi çalışma düzenimde denemek istiyorum; özellikle ilk adım oldukça uygulanabilir görünüyor.',
            'Kaynak kontrolü ve küçük deney fikri bence yazının en güçlü tarafı. Sonuçları ölçmek için basit bir not da tutacağım.',
            'Benzer bir problemi yaşıyordum. Büyük bir sistem kurmadan önce küçük bir rutinle başlamak mantıklı geldi.',
            'Bu konuya farklı bir açıdan bakmamı sağladı. Ekip içinde paylaşılabilecek güzel bir çerçeve olmuş.',
        ];

        return $bodies[$index % count($bodies)];
    }

    private function replyBody(int $index): string
    {
        $replies = [
            'Kesinlikle, küçük bir denemeyle başlamak sürdürülebilirliği çok artırıyor.',
            'Ben de aynı sonucu gördüm; yazılı bir kontrol listesi süreci belirgin biçimde kolaylaştırıyor.',
            'Buna ek olarak haftalık kısa bir değerlendirme yapmak iyi bir tamamlayıcı olabilir.',
            'Bu örnek, teoriyi doğrudan günlük iş akışına bağladığı için değerli.',
        ];

        return $replies[$index % count($replies)];
    }
}
