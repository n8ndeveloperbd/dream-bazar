<?php

namespace App\Services;

use App\Support\SettingStore;

class StoreSettingsService
{
    /**
     * @return array<string, string>
     */
    public static function brand(): array
    {
        $defaults = config('dreambazar.brand');

        return [
            'name' => (string) SettingStore::get('settings_general', 'store_name', $defaults['name']),
            'name_bn' => (string) SettingStore::get('settings_general', 'store_name_bn', $defaults['name_bn']),
            'logo_url' => (string) SettingStore::get('settings_branding', 'logo_url', ''),
            'favicon_url' => (string) SettingStore::get('settings_branding', 'favicon_url', ''),
            'tagline_bn' => $defaults['tagline_bn'],
            'tagline_en' => $defaults['tagline_en'],
            'description_bn' => (string) SettingStore::get('settings_footer', 'description_bn', $defaults['description_bn']),
            'description_en' => (string) SettingStore::get('settings_footer', 'description_en', $defaults['description_en']),
            'copyright' => (string) SettingStore::get('settings_footer', 'copyright', ''),
            'phone' => (string) SettingStore::get('settings_general', 'store_phone', $defaults['phone']),
            'phone_tel' => preg_replace('/[^+\d]/', '', (string) SettingStore::get('settings_general', 'store_phone', $defaults['phone_tel'])) ?: $defaults['phone_tel'],
            'whatsapp' => (string) SettingStore::get('settings_social', 'whatsapp_number', $defaults['whatsapp']),
            'email' => (string) SettingStore::get('settings_general', 'store_email', $defaults['email']),
            'currency' => (string) SettingStore::get('settings_general', 'store_currency', config('dreambazar.currency.symbol', '৳')),
            'address_bn' => (string) SettingStore::get('settings_footer', 'address_bn', $defaults['address_bn']),
            'address_en' => (string) SettingStore::get('settings_footer', 'address_en', $defaults['address_en']),
            'hours_bn' => (string) SettingStore::get('settings_footer', 'hours_bn', $defaults['hours_bn']),
            'hours_en' => (string) SettingStore::get('settings_footer', 'hours_en', $defaults['hours_en']),
            'facebook_url' => (string) SettingStore::get('settings_social', 'facebook_url', 'https://facebook.com'),
            'instagram_url' => (string) SettingStore::get('settings_social', 'instagram_url', 'https://instagram.com'),
            'youtube_url' => (string) SettingStore::get('settings_social', 'youtube_url', 'https://youtube.com'),
        ];
    }

    /**
     * @return array{visible: bool, bn: string, en: string}
     */
    public static function announcement(): array
    {
        $defaults = config('dreambazar.announcement');

        return [
            'visible' => (string) SettingStore::get('settings_branding', 'announcement_visible', '1') !== '0',
            'bn' => (string) SettingStore::get('settings_branding', 'announcement_bn', $defaults['bn']),
            'en' => (string) SettingStore::get('settings_branding', 'announcement_en', $defaults['en']),
        ];
    }

    /**
     * @return array{primary: string, primary_dark: string, accent: string}
     */
    public static function colors(): array
    {
        return [
            'primary' => (string) SettingStore::get('settings_branding', 'color_primary', '#164B35'),
            'primary_dark' => (string) SettingStore::get('settings_branding', 'color_primary_dark', '#103A2A'),
            'accent' => (string) SettingStore::get('settings_branding', 'color_accent', '#F58232'),
        ];
    }

    public static function seoTitle(string $fallback): string
    {
        $custom = trim((string) SettingStore::get('settings_seo', 'meta_title', ''));

        return $custom !== '' ? $custom : $fallback;
    }

    public static function seoDescription(string $fallback): string
    {
        $custom = trim((string) SettingStore::get('settings_seo', 'meta_description', ''));

        return $custom !== '' ? $custom : $fallback;
    }

    public static function policyText(string $key, string $fallback): string
    {
        $custom = trim((string) SettingStore::get('settings_pages', $key, ''));

        return $custom !== '' ? $custom : $fallback;
    }
}
