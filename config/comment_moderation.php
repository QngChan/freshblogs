<?php

return [
    'terms' => [
        'profanity' => [
            'label' => 'Küfür ve argo',
            'terms' => ['amk', 'aq', 'oç', 'siktir*', 'sikik*', 'orospu*', 'piç*', 'salak*', 'aptal*', 'şerefsiz*', 'ibne*', 'bok'],
        ],
        'religious' => [
            'label' => 'Dinî konular',
            'terms' => ['din', 'dini*', 'dinî*', 'Allah', 'İslam*', 'Müslüman*', 'Hristiyan*', 'Yahudi*', 'Kur\'an', 'Kuran', 'peygamber*', 'namaz*', 'dua*'],
        ],
        'political' => [
            'label' => 'Siyasi konular',
            'terms' => ['siyaset*', 'siyasi*', 'politik*', 'seçim*', 'cumhurbaşkan*', 'hükümet*', 'meclis*', 'milletvekili*', 'muhalefet*', 'iktidar*'],
        ],
        'legal' => [
            'label' => 'Hukukî konular',
            'terms' => ['hukuk*', 'dava*', 'mahkeme*', 'savcı*', 'avukat*', 'yargı*', 'suç*', 'ceza*', 'kanun*', 'yasa*'],
        ],
        'national_values' => [
            'label' => 'Millî ve manevî değerler',
            'terms' => ['vatan*', 'bayrak*', 'milli*', 'millî*', 'manevi*', 'şehit*', 'gazi*', 'Atatürk', 'terör*', 'asker*'],
        ],
        'sexual_orientation' => [
            'label' => 'Cinsel yönelim ifadeleri',
            'terms' => ['gay'],
        ],
    ],
];
