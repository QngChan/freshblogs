<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Post;
use App\Models\Tag;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

/**
 * Örnek yazılar. Metinler `content/*.md`, kapaklar `covers/*.webp` dosyalarından okunur.
 */
class PostSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        $authors = User::query()->whereIn('email', ['editor@freshblogs.test', 'user@freshblogs.test', 'deniz@freshblogs.test'])->pluck('id', 'email');

        foreach ($this->posts() as [$slug, $title, $excerpt, $category, $tags, $author, $daysAgo, $views]) {
            $body = trim(File::get(database_path("seeders/content/{$slug}.md")));
            $cover = "posts/covers/ornek-{$slug}.webp";
            Storage::disk('public')->put($cover, File::get(database_path("seeders/covers/{$slug}.webp")));

            $post = Post::query()->updateOrCreate(['slug' => $slug], [
                'user_id' => $authors["{$author}@freshblogs.test"],
                'title' => $title,
                'excerpt' => $excerpt,
                'body' => $body,
                'cover_image' => $cover,
                'status' => 'published',
                'published_at' => now()->subDays($daysAgo)->subHours(2),
                'publication_notified_at' => now(),
                'read_time_minutes' => max(1, (int) ceil(count(preg_split('/\s+/u', $body)) / 200)),
                'views' => $views,
            ]);

            $post->categories()->sync(Category::query()->where('slug', $category)->pluck('id'));
            $post->tags()->sync(collect($tags)->map(
                fn (string $name): int => Tag::query()->firstOrCreate(['slug' => Str::slug($name)], ['name' => $name])->id,
            ));
        }
    }

    /**
     * @return array<int, array{string, string, string, string, array<int, string>, string, int, int}>
     */
    private function posts(): array
    {
        return [
            ['laravel-istek-yolculugu', 'Bir Laravel isteğinin yolculuğu', 'Adres çubuğundan Blade görünümüne: rota, middleware, controller ve model sırayla ne yapıyor?', 'teknoloji', ['laravel', 'php', 'web'], 'editor', 1, 842],
            ['karanlik-mod-tasarimi', 'Karanlık mod renkleri ters çevirmek değildir', 'Kontrast, CSS değişkenleri ve kullanıcı tercihi: göz yormayan bir karanlık tema için küçük notlar.', 'tasarim', ['css', 'arayüz', 'erişilebilirlik'], 'editor', 2, 615],
            ['guclu-parola-yetmez', 'Güçlü parola tek başına yetmez', 'Parola yöneticisi, iki adımlı doğrulama ve geçiş anahtarları nasıl çalışıyor?', 'teknoloji', ['güvenlik', 'web'], 'deniz', 4, 978],
            ['not-defteri-yontemi', 'Üç uygulama yerine tek defter', 'Güne tek sayfa ayırmak, yapılacaklar listesini depodan karar listesine çeviriyor.', 'uretkenlik', ['odak', 'alışkanlık'], 'user', 6, 431],
            ['grafik-okuma-rehberi', 'Bir grafiğe kanmamak için üç soru', 'Eksen, zaman aralığı ve karşılaştırma: haberlerdeki grafikleri okumanın kısa yolu.', 'teknoloji', ['veri', 'tasarım'], 'deniz', 9, 356],
            ['kagitta-arayuz-tasarimi', 'Arayüzü önce kâğıda çiz', 'Altı kare yöntemi ile beş dakikada altı farklı ekran fikri üretmek.', 'tasarim', ['arayüz', 'eskiz'], 'editor', 12, 507],
            ['ilk-acik-kaynak-katkisi', 'İlk açık kaynak katkım bir yazım hatasıydı', 'Büyük bir özellik yazmadan da projelere katkı vermek mümkün. İşte ilk adımlar.', 'kariyer', ['git', 'açık kaynak'], 'user', 16, 689],
            ['islemci-nasil-dusunur', 'İşlemci aslında ne yapıyor?', 'Getir, çöz, çalıştır: milyarlarca kez tekrarlanan üç basit adım.', 'teknoloji', ['donanım', 'performans'], 'deniz', 21, 734],
            ['sakin-calisma-masasi', 'Daha sakin bir dijital masa', 'Bildirimleri üçe ayırmak ve günü sekmeleri kapatarak bitirmek üzerine.', 'uretkenlik', ['odak', 'alışkanlık'], 'editor', 27, 298],
            ['internet-okyanusun-altinda', 'İnternet bulutta değil, okyanusun dibinde', 'Kıtaları birbirine bağlayan denizaltı kabloları nasıl çalışıyor, kopunca ne oluyor?', 'teknoloji', ['ağ', 'donanım'], 'user', 34, 1204],
            ['toplanti-yerine-yazi', 'Toplantı yerine dört satır yazı', 'Grup ödevlerinde "ben öyle anlamamıştım" cümlesini bitiren kısa karar notu.', 'uretkenlik', ['ekip', 'iletişim'], 'deniz', 45, 263],
            ['ogrenirken-proje-secmek', 'Öğrenirken doğru projeyi seçmek', 'Video izlemekten üretmeye geçmek için bir haftada bitecek küçük projeler.', 'kariyer', ['öğrenme', 'alışkanlık'], 'editor', 62, 582],
        ];
    }
}
