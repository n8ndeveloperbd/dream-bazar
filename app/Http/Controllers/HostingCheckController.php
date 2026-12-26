<?php

namespace App\Http\Controllers;

use App\Console\Commands\HostingCheckCommand;
use Illuminate\Http\Request;
use Illuminate\View\View;

class HostingCheckController extends Controller
{
    public function __invoke(Request $request): View
    {
        $isLocal = app()->environment('local', 'testing');
        $enabled = (bool) config('dreambazar.hosting.enable_hosting_check_route', false);
        $expectedToken = (string) config('dreambazar.hosting.hosting_check_token', '');

        if (! $isLocal) {
            abort_unless($enabled, 404);
            if ($expectedToken !== '') {
                abort_unless(hash_equals($expectedToken, (string) $request->query('token', '')), 403);
            }
        }

        $checks = HostingCheckCommand::runChecks();
        $hasFailures = collect($checks)->contains(fn (array $c) => ! $c['ok'] && $c['level'] === 'fail');

        return view('storefront.hosting-check', [
            'checks' => $checks,
            'hasFailures' => $hasFailures,
        ]);
    }
}
