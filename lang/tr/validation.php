<?php

return [
    'required' => ':attribute alanı zorunludur.',
    'email' => ':attribute geçerli bir e-posta adresi olmalıdır.',
    'unique' => ':attribute daha önce kullanılmış.',
    'confirmed' => ':attribute tekrarı eşleşmiyor.',
    'min' => [
        'string' => ':attribute en az :min karakter olmalıdır.',
    ],
    'max' => [
        'string' => ':attribute en fazla :max karakter olabilir.',
    ],
    'exists' => 'Seçilen :attribute geçersiz.',
    'in' => 'Seçilen :attribute geçersiz.',
    'attributes' => [
        'name' => 'ad soyad',
        'email' => 'e-posta',
        'password' => 'şifre',
        'password_confirmation' => 'şifre tekrarı',
        'title' => 'başlık',
        'excerpt' => 'özet',
        'body' => 'içerik',
        'category_id' => 'kategori',
        'status' => 'yayın durumu',
    ],
];
