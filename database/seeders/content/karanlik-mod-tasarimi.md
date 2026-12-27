Karanlık mod, renkleri ters çevirmek değildir. Siyah zemine bembeyaz yazı koyunca göz daha çok yorulabilir.

## Kontrastı ayarlamak

Metin ile zemin arasında yeterli fark olmalı; WCAG ölçütü normal metin için en az 4,5:1 oranını ister. Ama en yüksek kontrast her zaman en rahat olan değildir. Kırık beyaz çoğu ekranda daha iyi durur.

## CSS değişkenleri

Renkleri tek yerde toplamak işi çok kolaylaştırıyor:

```css
:root { --zemin: #ffffff; --metin: #111111; }
.dark { --zemin: #0b0b0b; --metin: #ededed; }

body { background: var(--zemin); color: var(--metin); }
```

## Kullanıcının tercihine uymak

İşletim sistemi tercihi `prefers-color-scheme` ile okunur. Yine de siteye bir düğme koymak gerekir; sistemi karanlık olan biri senin yazını aydınlık okumak isteyebilir.
