<?php

namespace App\Livewire\Admin;

use App\Models\AuditLog;
use App\Support\SettingStore;
use Livewire\Attributes\Url;
use Livewire\Component;

class SettingsPanelManager extends Component
{
    public string $section = 'settings';

    #[Url(as: 'tab')]
    public string $tab = 'general';

    /** @var array<string, mixed> */
    public array $values = [];

    public function mount(string $section, string $initialTab): void
    {
        $this->section = $section;
        $this->tab = request()->query('tab', $initialTab);
        $this->loadValues();
    }

    public function setTab(string $tab): void
    {
        $this->tab = $tab;
        $this->loadValues();
    }

    protected function schema(): array
    {
        return [
            'tracking' => [
                'facebook' => [
                    'title' => 'Facebook Pixel & Conversions API',
                    'fields' => [
                        ['key' => 'fb_pixel_id', 'label' => 'Facebook Pixel ID', 'type' => 'text', 'encrypt' => false],
                        ['key' => 'fb_capi_token', 'label' => 'Conversions API Access Token', 'type' => 'password', 'encrypt' => true],
                        ['key' => 'fb_test_event_code', 'label' => 'Test Event Code (optional)', 'type' => 'text', 'encrypt' => false],
                    ],
                ],
                'tiktok' => [
                    'title' => 'TikTok Pixel & Events API',
                    'fields' => [
                        ['key' => 'tiktok_pixel_id', 'label' => 'TikTok Pixel ID', 'type' => 'text', 'encrypt' => false],
                        ['key' => 'tiktok_events_token', 'label' => 'Events API Token', 'type' => 'password', 'encrypt' => true],
                    ],
                ],
                'analytics' => [
                    'title' => 'Google Analytics (GA4)',
                    'fields' => [
                        ['key' => 'ga4_measurement_id', 'label' => 'GA4 Measurement ID (G-XXXX)', 'type' => 'text', 'encrypt' => false],
                        ['key' => 'gtm_container_id', 'label' => 'Google Tag Manager ID (GTM-XXXX)', 'type' => 'text', 'encrypt' => false],
                    ],
                ],
                'other' => [
                    'title' => 'Other Verification / Tracking Codes',
                    'fields' => [
                        ['key' => 'meta_verification', 'label' => 'Domain Verification Meta Tag Value', 'type' => 'text', 'encrypt' => false],
                        ['key' => 'head_notes', 'label' => 'Additional Tracking Notes', 'type' => 'textarea', 'encrypt' => false],
                    ],
                ],
            ],
            'comms' => [
                'sms' => [
                    'title' => 'SMS Gateway Configuration',
                    'fields' => [
                        ['key' => 'sms_provider', 'label' => 'Provider (e.g. SSLWireless / BulkSMSBD / Greenweb)', 'type' => 'text', 'encrypt' => false],
                        ['key' => 'sms_sender_id', 'label' => 'Sender ID', 'type' => 'text', 'encrypt' => false],
                        ['key' => 'sms_api_key', 'label' => 'API Key', 'type' => 'password', 'encrypt' => true],
                    ],
                ],
                'smtp' => [
                    'title' => 'Email (SMTP) Configuration',
                    'fields' => [
                        ['key' => 'mail_host', 'label' => 'SMTP Host', 'type' => 'text', 'encrypt' => false],
                        ['key' => 'mail_port', 'label' => 'SMTP Port', 'type' => 'text', 'encrypt' => false],
                        ['key' => 'mail_username', 'label' => 'SMTP Username', 'type' => 'text', 'encrypt' => false],
                        ['key' => 'mail_password', 'label' => 'SMTP Password', 'type' => 'password', 'encrypt' => true],
                        ['key' => 'mail_from', 'label' => 'From Email Address', 'type' => 'text', 'encrypt' => false],
                    ],
                ],
                'telegram' => [
                    'title' => 'Telegram Order Reports',
                    'fields' => [
                        ['key' => 'telegram_bot_token', 'label' => 'Telegram Bot Token', 'type' => 'password', 'encrypt' => true],
                        ['key' => 'telegram_chat_id', 'label' => 'Telegram Chat ID', 'type' => 'text', 'encrypt' => false],
                    ],
                ],
            ],
            'settings' => [
                'general' => [
                    'title' => 'General & Design',
                    'fields' => [
                        ['key' => 'store_name', 'label' => 'Store Name', 'type' => 'text', 'encrypt' => false, 'default' => 'Dream Bazar'],
                        ['key' => 'store_name_bn', 'label' => 'Store Name (Bengali)', 'type' => 'text', 'encrypt' => false, 'default' => 'ড্রিম বাজার'],
                        ['key' => 'store_phone', 'label' => 'Contact Phone', 'type' => 'text', 'encrypt' => false, 'default' => '01700-000000'],
                        ['key' => 'store_email', 'label' => 'Support Email', 'type' => 'text', 'encrypt' => false, 'default' => 'support@dreambazar.com.bd'],
                        ['key' => 'store_currency', 'label' => 'Currency Symbol', 'type' => 'text', 'encrypt' => false, 'default' => '৳'],
                    ],
                ],
                'branding' => [
                    'title' => 'Branding & Announcement',
                    'fields' => [
                        ['key' => 'logo_url', 'label' => 'Custom Logo URL / Path (optional)', 'type' => 'text', 'encrypt' => false],
                        ['key' => 'favicon_url', 'label' => 'Favicon URL / Path (optional)', 'type' => 'text', 'encrypt' => false],
                        ['key' => 'color_primary', 'label' => 'Primary Brand Color (Hex)', 'type' => 'text', 'encrypt' => false, 'default' => '#164B35'],
                        ['key' => 'color_primary_dark', 'label' => 'Dark Green Color (Hex)', 'type' => 'text', 'encrypt' => false, 'default' => '#103A2A'],
                        ['key' => 'color_accent', 'label' => 'Accent Color (Hex)', 'type' => 'text', 'encrypt' => false, 'default' => '#F58232'],
                        ['key' => 'announcement_visible', 'label' => 'Show Announcement Bar (1=Yes, 0=No)', 'type' => 'text', 'encrypt' => false, 'default' => '1'],
                        ['key' => 'announcement_bn', 'label' => 'Announcement Bar Text (Bengali)', 'type' => 'text', 'encrypt' => false, 'default' => 'সারা দেশে ক্যাশ অন ডেলিভারি সুবিধা'],
                        ['key' => 'announcement_en', 'label' => 'Announcement Bar Text (English)', 'type' => 'text', 'encrypt' => false, 'default' => 'Cash on Delivery available nationwide across Bangladesh'],
                    ],
                ],
                'footer' => [
                    'title' => 'Footer Content',
                    'fields' => [
                        ['key' => 'description_bn', 'label' => 'Footer Description (Bengali)', 'type' => 'textarea', 'encrypt' => false],
                        ['key' => 'description_en', 'label' => 'Footer Description (English)', 'type' => 'textarea', 'encrypt' => false],
                        ['key' => 'address_bn', 'label' => 'Store Address (Bengali)', 'type' => 'text', 'encrypt' => false],
                        ['key' => 'address_en', 'label' => 'Store Address (English)', 'type' => 'text', 'encrypt' => false],
                        ['key' => 'hours_bn', 'label' => 'Business Hours (Bengali)', 'type' => 'text', 'encrypt' => false],
                        ['key' => 'hours_en', 'label' => 'Business Hours (English)', 'type' => 'text', 'encrypt' => false],
                        ['key' => 'copyright', 'label' => 'Custom Copyright Text', 'type' => 'text', 'encrypt' => false],
                    ],
                ],
                'delivery-charge' => [
                    'title' => 'Delivery Charges (BDT)',
                    'fields' => [
                        ['key' => 'charge_inside_dhaka', 'label' => 'Inside Dhaka (৳)', 'type' => 'text', 'encrypt' => false, 'default' => '60'],
                        ['key' => 'charge_around_dhaka', 'label' => 'Around Dhaka (৳)', 'type' => 'text', 'encrypt' => false, 'default' => '100'],
                        ['key' => 'charge_outside_dhaka', 'label' => 'Outside Dhaka (৳)', 'type' => 'text', 'encrypt' => false, 'default' => '120'],
                    ],
                ],
                'delivery-zones' => [
                    'title' => 'Delivery Zones & ETA',
                    'fields' => [
                        ['key' => 'eta_inside_dhaka', 'label' => 'Inside Dhaka ETA', 'type' => 'text', 'encrypt' => false, 'default' => '1-2 business days'],
                        ['key' => 'eta_around_dhaka', 'label' => 'Around Dhaka ETA', 'type' => 'text', 'encrypt' => false, 'default' => '2-3 business days'],
                        ['key' => 'eta_outside_dhaka', 'label' => 'Outside Dhaka ETA', 'type' => 'text', 'encrypt' => false, 'default' => '3-5 business days'],
                    ],
                ],
                'payment' => [
                    'title' => 'Payment Methods',
                    'fields' => [
                        ['key' => 'cod_enabled', 'label' => 'Cash on Delivery (1=Enabled, 0=Disabled)', 'type' => 'text', 'encrypt' => false, 'default' => '1'],
                        ['key' => 'bkash_number', 'label' => 'bKash Merchant/Personal Number (optional)', 'type' => 'text', 'encrypt' => false],
                        ['key' => 'nagad_number', 'label' => 'Nagad Number (optional)', 'type' => 'text', 'encrypt' => false],
                    ],
                ],
                'orders-stock' => [
                    'title' => 'Orders & Stock Rules',
                    'fields' => [
                        ['key' => 'low_stock_threshold', 'label' => 'Low Stock Alert Threshold', 'type' => 'text', 'encrypt' => false, 'default' => '5'],
                        ['key' => 'order_prefix', 'label' => 'Order Number Prefix', 'type' => 'text', 'encrypt' => false, 'default' => 'DB-'],
                    ],
                ],
                'login-maintenance' => [
                    'title' => 'Customer Login & Maintenance Mode',
                    'fields' => [
                        ['key' => 'customer_registration', 'label' => 'Allow Registration (1=Yes, 0=No)', 'type' => 'text', 'encrypt' => false, 'default' => '1'],
                        ['key' => 'maintenance_mode', 'label' => 'Storefront Maintenance Mode (1=On, 0=Off)', 'type' => 'text', 'encrypt' => false, 'default' => '0'],
                    ],
                ],
                'seo' => [
                    'title' => 'SEO (Google)',
                    'fields' => [
                        ['key' => 'meta_title', 'label' => 'Default Meta Title', 'type' => 'text', 'encrypt' => false, 'default' => 'Dream Bazar — Trusted Online Shopping in Bangladesh'],
                        ['key' => 'meta_description', 'label' => 'Default Meta Description', 'type' => 'textarea', 'encrypt' => false],
                    ],
                ],
                'social' => [
                    'title' => 'Social Links',
                    'fields' => [
                        ['key' => 'facebook_url', 'label' => 'Facebook Page URL', 'type' => 'text', 'encrypt' => false],
                        ['key' => 'instagram_url', 'label' => 'Instagram URL', 'type' => 'text', 'encrypt' => false],
                        ['key' => 'youtube_url', 'label' => 'YouTube Channel URL', 'type' => 'text', 'encrypt' => false],
                        ['key' => 'whatsapp_number', 'label' => 'WhatsApp Number', 'type' => 'text', 'encrypt' => false, 'default' => '8801700000000'],
                    ],
                ],
                'pages' => [
                    'title' => 'Policy & Info Pages',
                    'fields' => [
                        ['key' => 'about_text', 'label' => 'About Us Content', 'type' => 'textarea', 'encrypt' => false],
                        ['key' => 'return_policy', 'label' => 'Return & Refund Policy', 'type' => 'textarea', 'encrypt' => false],
                        ['key' => 'privacy_policy', 'label' => 'Privacy Policy', 'type' => 'textarea', 'encrypt' => false],
                        ['key' => 'terms_text', 'label' => 'Terms & Conditions', 'type' => 'textarea', 'encrypt' => false],
                    ],
                ],
            ],
        ];
    }

    protected function loadValues(): void
    {
        $groupSchema = $this->schema()[$this->section][$this->tab] ?? null;
        if (! $groupSchema) {
            return;
        }
        $groupKey = $this->section.'_'.$this->tab;
        $this->values = [];
        foreach ($groupSchema['fields'] as $field) {
            if ($field['encrypt']) {
                $this->values[$field['key']] = '';
            } else {
                $this->values[$field['key']] = (string) SettingStore::get($groupKey, $field['key'], $field['default'] ?? '');
            }
        }
    }

    public function save(): void
    {
        $perm = match ($this->section) {
            'tracking' => 'tracking.manage',
            'comms' => 'comms.manage',
            default => 'settings.manage',
        };
        abort_unless(auth()->user()?->hasPermission($perm), 403);

        $groupSchema = $this->schema()[$this->section][$this->tab] ?? null;
        if (! $groupSchema) {
            return;
        }
        $groupKey = $this->section.'_'.$this->tab;
        foreach ($groupSchema['fields'] as $field) {
            $val = $this->values[$field['key']] ?? '';
            if ($field['encrypt']) {
                if ($val !== '') {
                    SettingStore::set($groupKey, $field['key'], $val, true);
                    $this->values[$field['key']] = '';
                }
            } else {
                SettingStore::set($groupKey, $field['key'], $val, false);
            }
        }

        AuditLog::record("settings.{$groupKey}.updated");
        session()->flash('msg', $groupSchema['title'].' saved successfully.');
    }

    public function render()
    {
        $tabs = $this->schema()[$this->section] ?? [];
        $activeTab = $tabs[$this->tab] ?? reset($tabs);
        $groupKey = $this->section.'_'.$this->tab;
        $configuredFlags = [];
        foreach ($activeTab['fields'] as $field) {
            if ($field['encrypt']) {
                $configuredFlags[$field['key']] = SettingStore::has($groupKey, $field['key']);
            }
        }

        return view('livewire.admin.settings-panel-manager', [
            'tabs' => $tabs,
            'activeTab' => $activeTab,
            'configuredFlags' => $configuredFlags,
        ]);
    }
}
