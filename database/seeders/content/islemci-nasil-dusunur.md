Bir işlemci aslında çok az şey bilir: Sayıları toplar, karşılaştırır ve bir yerden başka bir yere taşır. Onu etkileyici yapan, bunu saniyede milyarlarca kez yapmasıdır.

## Getir, çöz, çalıştır

Her komut kabaca üç adımdan geçer:

- **Getir:** Sıradaki komut bellekten okunur.
- **Çöz:** Komutun ne istediği anlaşılır.
- **Çalıştır:** İşlem yapılır ve sonuç bir yazmaca konur.

## Bellek neden darboğaz?

İşlemci hızlıdır, ana bellek ona göre yavaştır. Bu yüzden araya küçük ama hızlı önbellekler konur. Sık kullanılan veri L1 önbelleğinde ise işlemci neredeyse hiç beklemez.

## Bunu bilmek ne işe yarar?

Bir diziyi sırayla gezmek, bellekte rastgele zıplamaktan çoğu zaman daha hızlıdır; çünkü komşu veriler önbelleğe birlikte gelir. Yani iki kod aynı sayıda işlem yapsa bile süreleri farklı olabilir.
