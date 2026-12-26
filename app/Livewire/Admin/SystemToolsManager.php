<?php

namespace App\Livewire\Admin;

use App\Console\Commands\HostingCheckCommand;
use App\Models\AuditLog;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\File;
use Livewire\Attributes\Url;
use Livewire\Component;

class SystemToolsManager extends Component
{
    #[Url(as: 'tab')]
    public string $tab = 'backup';

    public ?string $actionOutput = null;

    public function mount(string $initialTab = 'backup'): void
    {
        $this->tab = request()->query('tab', $initialTab);
    }

    public function clearCache(string $target): void
    {
        abort_unless(auth()->user()?->hasPermission('system.manage'), 403);

        $command = match ($target) {
            'view' => 'view:clear',
            'config' => 'config:clear',
            'route' => 'route:clear',
            'cache' => 'cache:clear',
            default => null,
        };

        if (! $command) {
            return;
        }

        Artisan::call($command);
        AuditLog::record('system.cache_cleared', null, null, ['command' => $command]);
        $this->actionOutput = trim(Artisan::output()) ?: "{$command} executed successfully.";
    }

    public function clearLogs(): void
    {
        abort_unless(auth()->user()?->hasPermission('system.manage'), 403);
        $logPath = storage_path('logs/laravel.log');
        if (File::exists($logPath)) {
            File::put($logPath, '');
        }
        AuditLog::record('system.logs_cleared');
        $this->actionOutput = 'Application log cleared.';
    }

    public function render()
    {
        $logPath = storage_path('logs/laravel.log');
        $logLines = [];
        if (File::exists($logPath)) {
            $content = File::get($logPath);
            $all = array_filter(explode("\n", $content), fn (string $l) => $l !== '');
            $logLines = array_slice(array_reverse($all), 0, 80);
        }

        return view('livewire.admin.system-tools-manager', [
            'hostingChecks' => HostingCheckCommand::runChecks(),
            'logLines' => $logLines,
            'logSizeKb' => File::exists($logPath) ? round(File::size($logPath) / 1024, 1) : 0,
            'dbDriver' => config('database.default'),
            'phpVersion' => PHP_VERSION,
            'laravelVersion' => app()->version(),
        ]);
    }
}
