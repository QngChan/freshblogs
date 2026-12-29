<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Process;
use Minishlink\WebPush\VAPID;
use Throwable;

class GenerateWebPushKeys extends Command
{
    protected $signature = 'webpush:keys {--force : Mevcut anahtarların üzerine yazar} {--show : Anahtarları .env yerine ekrana JSON olarak yazar}';

    protected $description = 'Web Push (VAPID) anahtarlarını üretip .env dosyasına yazar';

    public function handle(): int
    {
        if ($this->option('show')) {
            $this->output->writeln(json_encode(VAPID::createVapidKeys(), JSON_THROW_ON_ERROR));

            return self::SUCCESS;
        }

        if (filled(config('services.webpush.public_key')) && ! $this->option('force')) {
            $this->components->info('Web Push anahtarları zaten tanımlı.');

            return self::SUCCESS;
        }

        try {
            // PHP, OPENSSL_CONF değerini yalnızca süreç başlarken okur; bu yüzden anahtar alt süreçte üretilir.
            $keys = json_decode(
                Process::path(base_path())->run([PHP_BINARY, 'artisan', 'webpush:keys', '--show'])->throw()->output(),
                true,
                flags: JSON_THROW_ON_ERROR,
            );
        } catch (Throwable $exception) {
            $this->components->warn('Web Push anahtarları üretilemedi, site push bildirimi olmadan çalışır: '.$exception->getMessage());

            return self::SUCCESS;
        }

        $this->writeEnvironment([
            'WEBPUSH_SUBJECT' => config('services.webpush.subject') ?: 'mailto:admin@freshblogs.test',
            'WEBPUSH_PUBLIC_KEY' => $keys['publicKey'],
            'WEBPUSH_PRIVATE_KEY' => $keys['privateKey'],
        ]);
        $this->components->info('Web Push anahtarları .env dosyasına yazıldı.');

        return self::SUCCESS;
    }

    /**
     * @param  array<string, string>  $values
     */
    private function writeEnvironment(array $values): void
    {
        $path = app()->environmentFilePath();
        $contents = File::exists($path) ? File::get($path) : '';

        foreach ($values as $key => $value) {
            $line = "{$key}={$value}";
            $contents = preg_match("/^{$key}=.*$/m", $contents) === 1
                ? preg_replace("/^{$key}=.*$/m", $line, $contents)
                : rtrim($contents)."\n{$line}\n";
        }

        File::put($path, $contents);
    }
}
