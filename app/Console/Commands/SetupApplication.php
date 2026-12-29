<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\File;

class SetupApplication extends Command
{
    protected $signature = 'app:setup';

    protected $description = 'Yerel kurulumu tamamlar: anahtarlar, veritabanı, örnek veri ve depolama bağlantısı';

    public function handle(): int
    {
        if (blank(config('app.key'))) {
            $this->call('key:generate');
        }

        $this->call('webpush:keys');

        $connection = config('database.default');
        $database = config("database.connections.{$connection}.database");

        if ($connection === 'sqlite' && $database !== ':memory:' && ! File::exists($database)) {
            File::put($database, '');
        }

        if ($this->call('migrate', ['--force' => true]) !== self::SUCCESS) {
            return self::FAILURE;
        }

        if (User::query()->doesntExist() && $this->call('db:seed', ['--force' => true]) !== self::SUCCESS) {
            return self::FAILURE;
        }

        if (! File::exists(public_path('storage'))) {
            $this->call('storage:link');
        }

        $this->components->info('Fresh Blogs hazır. Başlatmak için: composer dev → http://localhost:8000');

        return self::SUCCESS;
    }
}
