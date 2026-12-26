<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Throwable;

class HostingCheckCommand extends Command
{
    protected $signature = 'dreambazar:hosting-check {--json : Output diagnostics as JSON}';

    protected $description = 'Verify universal hosting compatibility (shared hosting, cPanel, BDIX, VPS) for Dream Bazar';

    public function handle(): int
    {
        $checks = self::runChecks();

        if ($this->option('json')) {
            $this->line(json_encode($checks, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE));
        } else {
            $this->info('Dream Bazar — Hosting Compatibility Check');
            $this->newLine();

            foreach ($checks as $check) {
                $status = $check['ok'] ? '<fg=green>[PASS]</>' : ($check['level'] === 'warn' ? '<fg=yellow>[WARN]</>' : '<fg=red>[FAIL]</>');
                $this->line(sprintf('%s %s — %s', $status, $check['label'], $check['detail']));
                if (! $check['ok'] && ! empty($check['fix'])) {
                    $this->line('       Fix: '.$check['fix']);
                }
            }
        }

        $failed = collect($checks)->contains(fn (array $c) => ! $c['ok'] && $c['level'] === 'fail');

        return $failed ? self::FAILURE : self::SUCCESS;
    }

    /**
     * @return array<int, array{key: string, label: string, ok: bool, level: string, detail: string, fix: string}>
     */
    public static function runChecks(): array
    {
        $checks = [];

        // 1. PHP Version
        $minPhp = '8.3.0';
        $phpOk = version_compare(PHP_VERSION, $minPhp, '>=');
        $checks[] = [
            'key' => 'php_version',
            'label' => 'PHP Version',
            'ok' => $phpOk,
            'level' => 'fail',
            'detail' => PHP_VERSION." (required >= {$minPhp})",
            'fix' => 'Switch PHP version to 8.3 or 8.4 in cPanel MultiPHP Manager / hosting panel.',
        ];

        // 2. Required Extensions
        $requiredExts = ['ctype', 'curl', 'dom', 'fileinfo', 'filter', 'hash', 'mbstring', 'openssl', 'pcre', 'pdo', 'session', 'tokenizer', 'xml', 'gd'];
        $missingExts = array_values(array_filter($requiredExts, fn (string $ext) => ! extension_loaded($ext)));
        $checks[] = [
            'key' => 'php_extensions',
            'label' => 'Required PHP Extensions',
            'ok' => empty($missingExts),
            'level' => 'fail',
            'detail' => empty($missingExts) ? 'All required extensions loaded' : 'Missing: '.implode(', ', $missingExts),
            'fix' => 'Enable missing PHP extensions in cPanel "Select PHP Version" or install php-<ext> on VPS.',
        ];

        // 3. MySQL / Database driver extension
        $hasMysql = extension_loaded('pdo_mysql');
        $checks[] = [
            'key' => 'mysql_driver',
            'label' => 'MySQL/MariaDB PDO Driver',
            'ok' => $hasMysql,
            'level' => 'warn',
            'detail' => $hasMysql ? 'pdo_mysql enabled' : 'pdo_mysql not enabled (SQLite fallback active locally)',
            'fix' => 'Enable pdo_mysql in hosting PHP extensions before switching DB_CONNECTION=mysql.',
        ];

        // 4. APP_KEY
        $appKey = (string) config('app.key');
        $keyOk = $appKey !== '' && strlen($appKey) >= 32;
        $checks[] = [
            'key' => 'app_key',
            'label' => 'APP_KEY Configuration',
            'ok' => $keyOk,
            'level' => 'fail',
            'detail' => $keyOk ? 'APP_KEY is configured' : 'APP_KEY is missing or too short',
            'fix' => 'Run `php artisan key:generate` locally or set a valid base64 APP_KEY inside .env.',
        ];

        // 5. Environment safety
        $prodDebugBad = app()->environment('production') && (bool) config('app.debug');
        $checks[] = [
            'key' => 'env_safety',
            'label' => 'Production Debug Safety',
            'ok' => ! $prodDebugBad,
            'level' => 'fail',
            'detail' => $prodDebugBad ? 'APP_DEBUG=true while APP_ENV=production' : 'APP_ENV='.app()->environment().', APP_DEBUG='.(config('app.debug') ? 'true' : 'false'),
            'fix' => 'Set APP_DEBUG=false in .env for any live server.',
        ];

        // 6. Database connectivity
        try {
            DB::connection()->getPdo();
            $dbOk = true;
            $dbDetail = 'Connected using driver: '.DB::connection()->getDriverName();
        } catch (Throwable $e) {
            $dbOk = false;
            $dbDetail = 'Database connection failed: '.$e->getMessage();
        }
        $checks[] = [
            'key' => 'db_connection',
            'label' => 'Database Connectivity',
            'ok' => $dbOk,
            'level' => 'fail',
            'detail' => $dbDetail,
            'fix' => 'Verify DB_CONNECTION, DB_HOST, DB_DATABASE, DB_USERNAME, and DB_PASSWORD in .env.',
        ];

        // 7. Writable directories
        foreach ([
            'storage_dir' => ['label' => 'Storage Directory Writable', 'path' => storage_path()],
            'storage_logs' => ['label' => 'Logs Directory Writable', 'path' => storage_path('logs')],
            'bootstrap_cache' => ['label' => 'Bootstrap Cache Writable', 'path' => base_path('bootstrap/cache')],
        ] as $key => $meta) {
            $writable = is_dir($meta['path']) && is_writable($meta['path']);
            $checks[] = [
                'key' => $key,
                'label' => $meta['label'],
                'ok' => $writable,
                'level' => 'fail',
                'detail' => $writable ? $meta['path'].' is writable' : $meta['path'].' is NOT writable',
                'fix' => 'Set directory permissions to 755 (or 775 where required by host) via cPanel File Manager or chmod.',
            ];
        }

        // 8. Public directory & Vite build assets
        $manifest = public_path('build/manifest.json');
        $manifestOk = File::exists($manifest);
        $checks[] = [
            'key' => 'vite_assets',
            'label' => 'Compiled Frontend Assets (public/build)',
            'ok' => $manifestOk,
            'level' => 'fail',
            'detail' => $manifestOk ? 'public/build/manifest.json found' : 'public/build/manifest.json missing',
            'fix' => 'Run `npm run build` locally and upload the generated public/build folder to the server.',
        ];

        // 9. Public images directory
        $imgOk = File::isDirectory(public_path('images')) && count(File::files(public_path('images'))) > 0;
        $checks[] = [
            'key' => 'public_images',
            'label' => 'Storefront Local Images',
            'ok' => $imgOk,
            'level' => 'warn',
            'detail' => $imgOk ? 'Local images present in public/images' : 'public/images is empty or missing',
            'fix' => 'Upload public/images contents to your web root images directory.',
        ];

        // 10. Storage symlink accessibility
        $storageLink = public_path('storage');
        $linkOk = File::exists($storageLink) || is_link($storageLink);
        $checks[] = [
            'key' => 'storage_link',
            'label' => 'Public Storage Access',
            'ok' => $linkOk,
            'level' => 'warn',
            'detail' => $linkOk ? 'public/storage exists' : 'public/storage link not created yet',
            'fix' => 'Run `php artisan storage:link` via SSH, or use the documented direct-public fallback for symlink-restricted shared hosting.',
        ];

        // 11. Shared-hosting friendly cache/session/queue defaults
        $cacheDriver = (string) config('cache.default');
        $sessionDriver = (string) config('session.driver');
        $queueDriver = (string) config('queue.default');
        $redisRequired = in_array('redis', [$cacheDriver, $sessionDriver, $queueDriver], true);
        $checks[] = [
            'key' => 'shared_hosting_drivers',
            'label' => 'Shared-Hosting Driver Compatibility',
            'ok' => ! $redisRequired || extension_loaded('redis'),
            'level' => 'warn',
            'detail' => "cache={$cacheDriver}, session={$sessionDriver}, queue={$queueDriver}",
            'fix' => 'Use file/database for cache and session, and database/sync for queue on shared hosting without Redis.',
        ];

        return $checks;
    }
}
