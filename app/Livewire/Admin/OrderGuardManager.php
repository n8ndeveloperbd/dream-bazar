<?php

namespace App\Livewire\Admin;

use App\Models\AuditLog;
use App\Models\BlockedEntity;
use App\Models\Order;
use App\Support\SettingStore;
use Illuminate\Support\Facades\DB;
use Livewire\Attributes\Url;
use Livewire\Component;

class OrderGuardManager extends Component
{
    #[Url(as: 'tab')]
    public string $tab = 'dashboard';

    // Limits & rules
    public string $maxOrdersPerDay = '3';
    public string $duplicateWindowHours = '24';
    public bool $autoHoldDuplicates = true;
    public bool $botCheckEnabled = true;
    public bool $blockVpn = false;

    // AI auto-call config
    public bool $aiCallEnabled = false;
    public string $aiProvider = 'disabled';
    public string $aiApiKey = '';

    // Block entity form
    public string $blockType = 'phone';
    public string $blockValue = '';
    public string $blockReason = '';

    public function mount(string $initialTab = 'dashboard'): void
    {
        $this->tab = request()->query('tab', $initialTab);
        $this->maxOrdersPerDay = (string) SettingStore::get('order_guard', 'max_orders_per_day', '3');
        $this->duplicateWindowHours = (string) SettingStore::get('order_guard', 'duplicate_window_hours', '24');
        $this->autoHoldDuplicates = (bool) SettingStore::get('order_guard', 'auto_hold_duplicates', true);
        $this->botCheckEnabled = (bool) SettingStore::get('order_guard', 'bot_check_enabled', true);
        $this->blockVpn = (bool) SettingStore::get('order_guard', 'block_vpn', false);
        $this->aiCallEnabled = (bool) SettingStore::get('order_guard', 'ai_call_enabled', false);
        $this->aiProvider = (string) SettingStore::get('order_guard', 'ai_provider', 'disabled');
    }

    public function saveLimits(): void
    {
        abort_unless(auth()->user()?->hasPermission('order-guard.manage'), 403);
        $this->validate([
            'maxOrdersPerDay' => ['required', 'integer', 'min:1', 'max:50'],
            'duplicateWindowHours' => ['required', 'integer', 'min:1', 'max:168'],
        ]);

        SettingStore::set('order_guard', 'max_orders_per_day', $this->maxOrdersPerDay);
        SettingStore::set('order_guard', 'duplicate_window_hours', $this->duplicateWindowHours);
        SettingStore::set('order_guard', 'auto_hold_duplicates', $this->autoHoldDuplicates ? '1' : '0');
        SettingStore::set('order_guard', 'bot_check_enabled', $this->botCheckEnabled ? '1' : '0');
        SettingStore::set('order_guard', 'block_vpn', $this->blockVpn ? '1' : '0');
        AuditLog::record('order_guard.rules_updated');
        session()->flash('msg', 'Order Guard rules saved.');
    }

    public function saveAiCall(): void
    {
        abort_unless(auth()->user()?->hasPermission('order-guard.manage'), 403);
        SettingStore::set('order_guard', 'ai_call_enabled', $this->aiCallEnabled ? '1' : '0');
        SettingStore::set('order_guard', 'ai_provider', $this->aiProvider);
        if ($this->aiApiKey !== '') {
            SettingStore::set('order_guard', 'ai_api_key', $this->aiApiKey, true);
            $this->aiApiKey = '';
        }
        AuditLog::record('order_guard.ai_updated');
        session()->flash('msg', 'AI Auto-Call configuration saved.');
    }

    public function addBlock(): void
    {
        abort_unless(auth()->user()?->hasPermission('order-guard.manage'), 403);
        $this->validate([
            'blockType' => ['required', 'in:ip,phone'],
            'blockValue' => ['required', 'string', 'min:4', 'max:120'],
            'blockReason' => ['nullable', 'string', 'max:255'],
        ]);

        BlockedEntity::updateOrCreate(
            ['type' => $this->blockType, 'value' => trim($this->blockValue)],
            ['reason' => $this->blockReason ?: 'Blocked by admin', 'blocked_by' => auth()->id(), 'is_active' => true]
        );
        AuditLog::record('order_guard.blocked_entity', null, null, ['type' => $this->blockType, 'value' => $this->blockValue]);
        $this->reset(['blockValue', 'blockReason']);
        session()->flash('msg', 'Entry added to blocklist.');
    }

    public function deleteBlock(int $id): void
    {
        abort_unless(auth()->user()?->hasPermission('order-guard.manage'), 403);
        BlockedEntity::whereKey($id)->delete();
        session()->flash('msg', 'Entry removed from blocklist.');
    }

    public function toggleBlock(int $id): void
    {
        abort_unless(auth()->user()?->hasPermission('order-guard.manage'), 403);
        $entry = BlockedEntity::findOrFail($id);
        $entry->update(['is_active' => ! $entry->is_active]);
    }

    public function render()
    {
        $duplicates = Order::query()
            ->select('customer_phone', DB::raw('COUNT(*) as order_count'))
            ->where('is_incomplete', false)
            ->groupBy('customer_phone')
            ->havingRaw('COUNT(*) > 1')
            ->orderByDesc('order_count')
            ->limit(20)
            ->get();

        return view('livewire.admin.order-guard-manager', [
            'blocks' => BlockedEntity::with('blocker:id,name')->latest()->get(),
            'duplicates' => $duplicates,
            'aiKeyConfigured' => SettingStore::has('order_guard', 'ai_api_key'),
            'stats' => [
                'blocked_phones' => BlockedEntity::where('type', 'phone')->where('is_active', true)->count(),
                'blocked_ips' => BlockedEntity::where('type', 'ip')->where('is_active', true)->count(),
                'duplicate_phones' => $duplicates->count(),
                'held_orders' => Order::where('status', 'on_hold')->count(),
            ],
        ]);
    }
}
