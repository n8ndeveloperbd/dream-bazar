<?php

namespace App\Livewire\Admin;

use App\Models\AuditLog;
use App\Models\Order;
use App\Support\SettingStore;
use Illuminate\Support\Facades\Http;
use Livewire\Attributes\Url;
use Livewire\Component;

class CourierManager extends Component
{
    #[Url(as: 'tab')]
    public string $tab = 'steadfast';

    // Steadfast
    public string $sfBaseUrl = 'https://portal.packzy.com/api/v1';
    public string $sfApiKey = '';
    public string $sfSecretKey = '';
    public ?string $sfStatusMessage = null;

    // Pathao
    public string $ptBaseUrl = 'https://api-hermes.pathao.com';
    public string $ptClientId = '';
    public string $ptClientSecret = '';
    public string $ptUsername = '';
    public string $ptPassword = '';
    public ?string $ptStatusMessage = null;

    public function mount(string $initialTab = 'steadfast'): void
    {
        $this->tab = request()->query('tab', $initialTab);
        $this->sfBaseUrl = (string) SettingStore::get('courier_steadfast', 'base_url', $this->sfBaseUrl);
        $this->ptBaseUrl = (string) SettingStore::get('courier_pathao', 'base_url', $this->ptBaseUrl);
        $this->ptClientId = (string) SettingStore::get('courier_pathao', 'client_id', '');
        $this->ptUsername = (string) SettingStore::get('courier_pathao', 'username', '');
    }

    public function saveSteadfast(): void
    {
        abort_unless(auth()->user()?->hasPermission('courier.manage'), 403);
        $this->validate(['sfBaseUrl' => ['required', 'url']]);

        SettingStore::set('courier_steadfast', 'base_url', $this->sfBaseUrl);
        if ($this->sfApiKey !== '') {
            SettingStore::set('courier_steadfast', 'api_key', $this->sfApiKey, true);
            $this->sfApiKey = '';
        }
        if ($this->sfSecretKey !== '') {
            SettingStore::set('courier_steadfast', 'secret_key', $this->sfSecretKey, true);
            $this->sfSecretKey = '';
        }
        AuditLog::record('courier.steadfast_updated');
        session()->flash('msg', 'Steadfast configuration saved securely.');
    }

    public function testSteadfast(): void
    {
        abort_unless(auth()->user()?->hasPermission('courier.manage'), 403);
        $apiKey = SettingStore::get('courier_steadfast', 'api_key');
        $secret = SettingStore::get('courier_steadfast', 'secret_key');

        if (! $apiKey || ! $secret) {
            $this->sfStatusMessage = 'Not configured: Save API Key and Secret Key before testing.';

            return;
        }

        try {
            $res = Http::timeout(8)->withHeaders([
                'Api-Key' => $apiKey,
                'Secret-Key' => $secret,
            ])->get(rtrim($this->sfBaseUrl, '/').'/get_balance');

            $this->sfStatusMessage = $res->successful()
                ? 'Connected (HTTP '.$res->status().').'
                : 'Connection failed (HTTP '.$res->status().'). Verify your credentials.';
        } catch (\Throwable $e) {
            $this->sfStatusMessage = 'Network error: '.$e->getMessage();
        }
    }

    public function savePathao(): void
    {
        abort_unless(auth()->user()?->hasPermission('courier.manage'), 403);
        $this->validate(['ptBaseUrl' => ['required', 'url']]);

        SettingStore::set('courier_pathao', 'base_url', $this->ptBaseUrl);
        SettingStore::set('courier_pathao', 'client_id', $this->ptClientId);
        SettingStore::set('courier_pathao', 'username', $this->ptUsername);
        if ($this->ptClientSecret !== '') {
            SettingStore::set('courier_pathao', 'client_secret', $this->ptClientSecret, true);
            $this->ptClientSecret = '';
        }
        if ($this->ptPassword !== '') {
            SettingStore::set('courier_pathao', 'password', $this->ptPassword, true);
            $this->ptPassword = '';
        }
        AuditLog::record('courier.pathao_updated');
        session()->flash('msg', 'Pathao configuration saved securely.');
    }

    public function testPathao(): void
    {
        abort_unless(auth()->user()?->hasPermission('courier.manage'), 403);
        if (! SettingStore::has('courier_pathao', 'client_secret') || $this->ptClientId === '') {
            $this->ptStatusMessage = 'Not configured: Save Client ID and Client Secret before testing.';

            return;
        }
        $this->ptStatusMessage = 'Credentials stored securely. Issue a live token request once Pathao sandbox/production credentials are verified.';
    }

    public function render()
    {
        $courierFilter = $this->tab === 'pathao' ? 'Pathao' : 'Steadfast';

        return view('livewire.admin.courier-manager', [
            'sfConfigured' => SettingStore::has('courier_steadfast', 'api_key') && SettingStore::has('courier_steadfast', 'secret_key'),
            'ptConfigured' => $this->ptClientId !== '' && SettingStore::has('courier_pathao', 'client_secret'),
            'parcels' => Order::where('courier_name', $courierFilter)->latest()->limit(15)->get(),
        ]);
    }
}
