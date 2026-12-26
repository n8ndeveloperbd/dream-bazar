<?php

namespace App\Support;

use App\Models\Setting;
use App\Services\HomepageSectionService;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Crypt;
use Throwable;

class SettingStore
{
    public static function get(string $group, string $key, mixed $default = null): mixed
    {
        $record = Setting::where('group', $group)->where('key', $key)->first();
        if (! $record) {
            return $default;
        }

        if ($record->is_encrypted && $record->value !== null && $record->value !== '') {
            try {
                return Crypt::decryptString($record->value);
            } catch (Throwable) {
                return $default;
            }
        }

        return $record->value ?? $default;
    }

    public static function has(string $group, string $key): bool
    {
        $record = Setting::where('group', $group)->where('key', $key)->first();

        return $record !== null && $record->value !== null && $record->value !== '';
    }

    public static function set(string $group, string $key, mixed $value, bool $encrypt = false): void
    {
        $stored = $value === null ? null : (string) $value;
        if ($encrypt && $stored !== null && $stored !== '') {
            $stored = Crypt::encryptString($stored);
        }

        Setting::updateOrCreate(
            ['group' => $group, 'key' => $key],
            ['value' => $stored, 'is_encrypted' => $encrypt]
        );

        // Immediate cache invalidation on every settings update
        Cache::forget('dreambazar.settings');
        HomepageSectionService::clearCache();
    }

    /**
     * @return array<string, mixed>
     */
    public static function group(string $group): array
    {
        return Setting::where('group', $group)->get()
            ->mapWithKeys(function (Setting $s) {
                if ($s->is_encrypted) {
                    return [$s->key => ($s->value ? '********' : '')];
                }

                return [$s->key => $s->value];
            })
            ->all();
    }
}
