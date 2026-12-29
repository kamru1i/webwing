<?php

namespace App\Support;

use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schema;
use Throwable;

final class VercelBootstrap
{
    private static bool $prepared = false;

    private static bool $schemaChecked = false;

    public static function isVercel(): bool
    {
        return (bool) (getenv('VERCEL') ?: ($_ENV['VERCEL'] ?? ($_SERVER['VERCEL'] ?? false)));
    }

    public static function prepare(): void
    {
        if (self::$prepared || ! self::isVercel()) {
            return;
        }

        self::$prepared = true;

        $directories = [
            '/tmp/views',
            '/tmp/storage',
            '/tmp/storage/app',
            '/tmp/storage/framework',
            '/tmp/storage/framework/cache',
            '/tmp/storage/framework/cache/data',
            '/tmp/storage/framework/sessions',
            '/tmp/storage/framework/views',
            '/tmp/storage/logs',
        ];

        foreach ($directories as $directory) {
            if (! is_dir($directory)) {
                @mkdir($directory, 0775, true);
            }
        }

        $postgresUrl = getenv('POSTGRES_URL') ?: ($_ENV['POSTGRES_URL'] ?? ($_SERVER['POSTGRES_URL'] ?? ''));
        $connection = getenv('DB_CONNECTION') ?: ($_ENV['DB_CONNECTION'] ?? ($_SERVER['DB_CONNECTION'] ?? ($postgresUrl !== '' ? 'pgsql' : 'sqlite')));

        if ($connection === 'sqlite' && $postgresUrl === '') {
            $sqlitePath = '/tmp/database.sqlite';

            if (! file_exists($sqlitePath)) {
                @touch($sqlitePath);
            }

            putenv("DB_DATABASE={$sqlitePath}");
            $_ENV['DB_DATABASE'] = $sqlitePath;
            $_SERVER['DB_DATABASE'] = $sqlitePath;
        }
    }

    public static function ensureDatabaseReady(): void
    {
        if (self::$schemaChecked || ! self::isVercel()) {
            return;
        }

        self::$schemaChecked = true;

        $connection = config('database.default');

        if ($connection !== 'sqlite') {
            return;
        }

        try {
            if (! Schema::hasTable('migrations') || ! Schema::hasTable('services') || ! Schema::hasTable('projects')) {
                Artisan::call('migrate', ['--force' => true]);
                Artisan::call('db:seed', ['--force' => true]);
            }
        } catch (Throwable $e) {
            error_log('Vercel SQLite bootstrap error: '.$e->getMessage());
        }
    }
}
