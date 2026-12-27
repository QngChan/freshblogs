<?php

/*
 * Yalnızca hakaret ve küfür engellenir; din, siyaset veya hukuk gibi konular serbesttir.
 * Sonu * ile biten kelimeler ek almış hâlleriyle de eşleşir.
 * Yeni kelimeler yönetim panelindeki "Yasaklı kelimeler" ekranından eklenir.
 */
return [
    'terms' => [
        'profanity' => [
            'label' => 'Küfür ve argo',
            'terms' => ['amk', 'aq', 'oç', 'siktir*', 'sikik*', 'sikeyim', 'orospu*', 'piç', 'pezevenk*', 'yarrak*', 'kahpe*'],
        ],
        'insult' => [
            'label' => 'Kişiye hakaret',
            'terms' => ['salak*', 'aptal*', 'gerizekalı*', 'geri zekalı*', 'şerefsiz*', 'ibne*'],
        ],
        'values' => [
            'label' => 'Dinî ve millî değerlere hakaret',
            'terms' => ['allahsız*', 'din düşmanı*', 'dine küfür', 'dine hakaret', 'peygambere hakaret', 'bayrağa hakaret', 'vatan haini*', 'şehitlere hakaret', 'Atatürk\'e hakaret'],
        ],
    ],
];
