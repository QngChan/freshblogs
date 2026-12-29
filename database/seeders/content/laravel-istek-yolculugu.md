Tarayıcıya bir adres yazıp Enter'a bastığında Laravel tarafında neler oluyor? Bu yolu bir kez takip edince hataları bulmak çok kolaylaşıyor.

## 1. Rota

Her şey `routes/web.php` dosyasında başlar. Laravel, adrese uyan ilk rotayı bulur.

```php
Route::get('posts/{post:slug}', [PostController::class, 'show'])
    ->name('posts.show');
```

## 2. Middleware

İstek controller'a varmadan önce kontrol noktalarından geçer. Giriş yapılmış mı, site bakımda mı, kullanıcının yetkisi var mı? Cevap olumsuzsa istek burada durur.

## 3. Controller ve model

Controller işi yönetir, veriyi model getirir. Eloquent sayesinde ilişkiler okunaklı kalır:

```php
$posts = Post::query()
    ->with('author')
    ->latest('published_at')
    ->paginate(10);
```

Buradaki `with('author')` önemli. Yazılmazsa her yazı için ayrı bir sorgu çalışır; buna *N+1 problemi* denir.

## 4. Blade

Son olarak veri bir Blade görünümüne verilir ve HTML olarak tarayıcıya döner. `{{ }}` kullandığında çıktı otomatik olarak güvenli hâle getirilir.
