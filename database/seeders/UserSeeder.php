<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * README.md dosyasındaki örnek hesapları oluşturur veya parolalarını eşitler.
     */
    public function run(): void
    {
        $accounts = [
            ['admin@freshblogs.test', 'Fresh Blogs Admin', 'admin'],
            ['editor@freshblogs.test', 'Fresh Blogs Editör', 'content_manager'],
            ['user@freshblogs.test', 'Fresh Blogs Okur', 'user'],
            ['deniz@freshblogs.test', 'Deniz Aydın', 'user'],
        ];

        foreach ($accounts as [$email, $name, $role]) {
            User::query()->updateOrCreate(['email' => $email], [
                'name' => $name,
                'password' => config('freshblogs.seed_password'),
                'role' => $role,
            ])->forceFill(['email_verified_at' => now()])->save();
        }
    }
}
