<?php

namespace App\Support;

class OrderLifecycle
{
    /**
     * All supported statuses with labels and badge styling.
     *
     * @return array<string, array{label_en: string, label_bn: string, badge: string}>
     */
    public static function statuses(): array
    {
        return [
            'pending' => ['label_en' => 'Pending (New)', 'label_bn' => 'পেন্ডিং (নতুন)', 'badge' => 'bg-amber-50 text-amber-800 border-amber-200'],
            'confirmed' => ['label_en' => 'Confirmed', 'label_bn' => 'কনফার্মড', 'badge' => 'bg-indigo-50 text-indigo-800 border-indigo-200'],
            'processing' => ['label_en' => 'Processing', 'label_bn' => 'প্রসেসিং', 'badge' => 'bg-violet-50 text-violet-800 border-violet-200'],
            'with_courier' => ['label_en' => 'With Courier', 'label_bn' => 'কুরিয়ারে', 'badge' => 'bg-blue-50 text-blue-800 border-blue-200'],
            'delivered' => ['label_en' => 'Delivered', 'label_bn' => 'ডেলিভারড', 'badge' => 'bg-emerald-50 text-emerald-800 border-emerald-200'],
            'on_hold' => ['label_en' => 'On Hold', 'label_bn' => 'হোল্ডে রাখা', 'badge' => 'bg-yellow-50 text-yellow-800 border-yellow-200'],
            'cancelled' => ['label_en' => 'Cancelled', 'label_bn' => 'বাতিল', 'badge' => 'bg-rose-50 text-rose-800 border-rose-200'],
            'returned' => ['label_en' => 'Returned', 'label_bn' => 'রিটার্নড', 'badge' => 'bg-orange-50 text-orange-800 border-orange-200'],
        ];
    }

    /**
     * Strict transition matrix to prevent invalid lifecycle jumps.
     *
     * @return array<string, array<int, string>>
     */
    public static function allowedTransitions(): array
    {
        return [
            'pending' => ['confirmed', 'on_hold', 'cancelled'],
            'on_hold' => ['pending', 'confirmed', 'cancelled'],
            'confirmed' => ['processing', 'on_hold', 'cancelled'],
            'processing' => ['with_courier', 'on_hold', 'cancelled'],
            'with_courier' => ['delivered', 'returned'],
            'delivered' => ['returned'],
            'cancelled' => ['pending'],
            'returned' => [],
        ];
    }

    public static function canTransition(string $from, string $to): bool
    {
        if ($from === $to) {
            return true;
        }

        $allowed = self::allowedTransitions()[$from] ?? [];

        return in_array($to, $allowed, true);
    }

    /**
     * @return array<int, string>
     */
    public static function nextStatuses(string $from): array
    {
        return self::allowedTransitions()[$from] ?? [];
    }

    public static function label(string $status, ?string $locale = null): string
    {
        $locale ??= app()->getLocale();
        $meta = self::statuses()[$status] ?? null;

        if (! $meta) {
            return ucfirst(str_replace('_', ' ', $status));
        }

        return $locale === 'en' ? $meta['label_en'] : $meta['label_bn'];
    }

    public static function badgeClass(string $status): string
    {
        return self::statuses()[$status]['badge'] ?? 'bg-gray-100 text-gray-700 border-gray-200';
    }

    /**
     * @return array<string, string>
     */
    public static function sources(): array
    {
        return [
            'website' => 'Website',
            'phone' => 'Phone',
            'whatsapp' => 'WhatsApp',
            'facebook' => 'Facebook',
            'manual' => 'Manual',
        ];
    }
}
