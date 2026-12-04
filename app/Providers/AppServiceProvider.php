<?php

namespace App\Providers;

use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\ServiceProvider;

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
        $isVercel = (bool) (isset($_ENV['VERCEL']) || isset($_SERVER['VERCEL']) || getenv('VERCEL'));

        if ($this->app->environment('production') || $isVercel) {
            URL::forceScheme('https');
        }

        if ($isVercel && !$this->app->runningInConsole()) {
            $this->ensureServerlessDatabaseReady();
        }
    }

    /**
     * Siapkan database otomatis saat berjalan di environment serverless (Vercel)
     * apabila menggunakan SQLite /tmp demo atau DB_AUTO_MIGRATE=true.
     */
    private function ensureServerlessDatabaseReady(): void
    {
        $connection = config('database.default');

        if ($connection === 'sqlite') {
            $dbPath = config('database.connections.sqlite.database');
            if ($dbPath && $dbPath !== ':memory:' && (!file_exists($dbPath) || filesize($dbPath) === 0 || !Schema::hasTable('users'))) {
                $dir = dirname($dbPath);
                if (!is_dir($dir)) {
                    @mkdir($dir, 0777, true);
                }

                $lockHandle = @fopen('/tmp/.simlab_sqlite_init.lock', 'c');
                if ($lockHandle) {
                    @flock($lockHandle, LOCK_EX);
                }

                try {
                    if (!file_exists($dbPath)) {
                        @touch($dbPath);
                    }
                    if (!Schema::hasTable('users')) {
                        Artisan::call('migrate', ['--force' => true]);
                    }
                    if (Schema::hasTable('users') && \App\Models\User::count() === 0) {
                        Artisan::call('db:seed', ['--force' => true]);
                    }
                } finally {
                    if ($lockHandle) {
                        @flock($lockHandle, LOCK_UN);
                        @fclose($lockHandle);
                    }
                }
            }
            return;
        }

        if (filter_var(env('DB_AUTO_MIGRATE', false), FILTER_VALIDATE_BOOLEAN)) {
            $lockFile = '/tmp/.simlab_db_ready';
            if (!file_exists($lockFile)) {
                if (!Schema::hasTable('users')) {
                    Artisan::call('migrate', ['--force' => true]);
                    Artisan::call('db:seed', ['--force' => true]);
                }
                @touch($lockFile);
            }
        }
    }
}
