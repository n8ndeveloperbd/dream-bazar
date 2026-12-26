<?php

namespace App\Livewire\Admin;

use App\Models\AuditLog;
use App\Models\FraudCheck;
use App\Models\Order;
use App\Support\SettingStore;
use Livewire\Attributes\Url;
use Livewire\Component;

class FraudCheckerManager extends Component
{
    #[Url(as: 'tab')]
    public string $tab = 'check';

    public string $phone = '';
    public ?array $lastResult = null;

    // Auto-hold rules
    public bool $autoHoldEnabled = false;
    public string $minSuccessRate = '60';
    public string $minReturnCount = '2';

    // API Setup
    public string $provider = 'unconfigured';
    public string $apiKey = '';
    public string $apiBaseUrl = '';

    public function mount(string $initialTab = 'check'): void
    {
        $this->tab = request()->query('tab', $initialTab);
        $this->autoHoldEnabled = (bool) SettingStore::get('fraud_checker', 'auto_hold_enabled', false);
        $this->minSuccessRate = (string) SettingStore::get('fraud_checker', 'min_success_rate', '60');
        $this->minReturnCount = (string) SettingStore::get('fraud_checker', 'min_return_count', '2');
        $this->provider = (string) SettingStore::get('fraud_checker', 'provider', 'unconfigured');
        $this->apiBaseUrl = (string) SettingStore::get('fraud_checker', 'api_base_url', '');
    }

    public function checkNumber(): void
    {
        abort_unless(auth()->user()?->hasPermission('fraud.check'), 403);
        $this->validate(['phone' => ['required', 'regex:/^01[3-9]\d{8}$/']]);

        // Query real internal Dream Bazar order history (never invent fake external scores)
        $orders = Order::where('customer_phone', $this->phone)->where('is_incomplete', false)->get();
        $delivered = $orders->where('status', 'delivered')->count();
        $returned = $orders->where('status', 'returned')->count();
        $cancelled = $orders->where('status', 'cancelled')->count();
        $denom = $delivered + $returned;
        $successRate = $denom > 0 ? round(($delivered / $denom) * 100, 1) : null;

        $externalConfigured = SettingStore::has('fraud_checker', 'api_key') && $this->provider !== 'unconfigured';
        $status = $returned >= (int) $this->minReturnCount ? 'flagged' : ($externalConfigured ? 'clean' : 'unconfigured');
        $summary = "Internal DB: {$orders->count()} order(s), {$delivered} delivered, {$returned} returned, {$cancelled} cancelled."
            .($externalConfigured ? '' : ' External courier fraud API is not configured yet.');

        $record = FraudCheck::create([
            'phone' => $this->phone,
            'provider' => $externalConfigured ? $this->provider : 'internal_history',
            'status' => $status,
            'success_rate' => $successRate,
            'summary' => $summary,
            'payload' => ['orders' => $orders->count(), 'delivered' => $delivered, 'returned' => $returned, 'cancelled' => $cancelled],
            'checked_by' => auth()->id(),
            'checked_at' => now(),
        ]);

        $this->lastResult = $record->toArray();
        session()->flash('msg', 'Fraud check completed using verified internal order history.');
    }

    public function saveAutoHold(): void
    {
        abort_unless(auth()->user()?->hasPermission('fraud.check'), 403);
        $this->validate([
            'minSuccessRate' => ['required', 'integer', 'min:0', 'max:100'],
            'minReturnCount' => ['required', 'integer', 'min:1', 'max:20'],
        ]);
        SettingStore::set('fraud_checker', 'auto_hold_enabled', $this->autoHoldEnabled ? '1' : '0');
        SettingStore::set('fraud_checker', 'min_success_rate', $this->minSuccessRate);
        SettingStore::set('fraud_checker', 'min_return_count', $this->minReturnCount);
        AuditLog::record('fraud_checker.auto_hold_updated');
        session()->flash('msg', 'Auto-hold rules saved.');
    }

    public function saveApiSetup(): void
    {
        abort_unless(auth()->user()?->hasPermission('fraud.check'), 403);
        SettingStore::set('fraud_checker', 'provider', $this->provider);
        SettingStore::set('fraud_checker', 'api_base_url', $this->apiBaseUrl);
        if ($this->apiKey !== '') {
            SettingStore::set('fraud_checker', 'api_key', $this->apiKey, true);
            $this->apiKey = '';
        }
        AuditLog::record('fraud_checker.api_updated');
        session()->flash('msg', 'Fraud API settings saved (credentials encrypted).');
    }

    public function render()
    {
        return view('livewire.admin.fraud-checker-manager', [
            'history' => FraudCheck::with('checker:id,name')->latest('checked_at')->limit(15)->get(),
            'apiKeyConfigured' => SettingStore::has('fraud_checker', 'api_key'),
        ]);
    }
}
