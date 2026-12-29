<?php

namespace App\Providers;

use App\Models\Announcement;
use App\Models\CommentReport;
use App\Models\ContactMessage;
use Carbon\CarbonImmutable;
use Illuminate\Foundation\DevCommands;
use Illuminate\Support\Facades\Date;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;
use Illuminate\Validation\Rules\Password;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        $this->configureDefaults();
        $this->configureLocalProcesses();
        $this->configureLayoutData();
    }

    /**
     * Ana düzenin duyuru bandı ve bildirim sayısı, yönetim menüsünün bekleyen iş sayıları.
     */
    protected function configureLayoutData(): void
    {
        View::composer('layouts.fresh', function ($view): void {
            $user = auth()->user();

            $view->with([
                'bannerAnnouncement' => Announcement::bannerFor($user, session('dismissed_announcements', [])),
                'unreadNotifications' => $user?->unreadNotificationsCount() ?? 0,
            ]);
        });

        View::composer('layouts.admin', fn ($view) => $view->with([
            'openMessageCount' => ContactMessage::query()->where('status', 'open')->count(),
            'openReportCount' => CommentReport::query()->where('status', 'open')->count(),
        ]));
    }

    /**
     * `composer dev` süreçlerini ve Windows'ta push şifrelemesi için gereken OpenSSL ayarını hazırlar.
     */
    protected function configureLocalProcesses(): void
    {
        if (! app()->runningInConsole()) {
            return;
        }

        if (PHP_OS_FAMILY === 'Windows' && getenv('OPENSSL_CONF') === false) {
            $opensslConfig = resource_path('openssl/openssl.cnf');
            putenv("OPENSSL_CONF={$opensslConfig}");
            // Symfony Process yalnızca $_SERVER içinde de bulunan değişkenleri alt sürece aktarır.
            $_SERVER['OPENSSL_CONF'] = $opensslConfig;
        }

        DevCommands::artisan('schedule:work', 'scheduler');
    }

    /**
     * Configure default behaviors for production-ready applications.
     */
    protected function configureDefaults(): void
    {
        Schema::defaultStringLength(191);
        Date::use(CarbonImmutable::class);

        DB::prohibitDestructiveCommands(
            app()->isProduction(),
        );

        Password::defaults(fn (): ?Password => app()->isProduction()
            ? Password::min(12)
                ->mixedCase()
                ->letters()
                ->numbers()
                ->symbols()
                ->uncompromised()
            : null,
        );
    }
}
