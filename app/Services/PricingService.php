<?php

namespace App\Services;

use App\Models\Coupon;
use App\Models\SalesBooster;
use App\Support\SettingStore;

class PricingService
{
    /**
     * Single source of truth for delivery zones & charges (Admin Settings -> DB -> config fallback).
     *
     * @return array<string, array<string, mixed>>
     */
    public static function deliveryZones(): array
    {
        $defaults = config('dreambazar.delivery_zones');

        $insideCharge = (int) SettingStore::get('settings_delivery-charge', 'charge_inside_dhaka', $defaults['inside_dhaka']['charge']);
        $aroundCharge = (int) SettingStore::get('settings_delivery-charge', 'charge_around_dhaka', $defaults['around_dhaka']['charge']);
        $outsideCharge = (int) SettingStore::get('settings_delivery-charge', 'charge_outside_dhaka', $defaults['outside_dhaka']['charge']);

        return [
            'inside_dhaka' => array_merge($defaults['inside_dhaka'], [
                'charge' => $insideCharge,
                'eta_en' => (string) SettingStore::get('settings_delivery-zones', 'eta_inside_dhaka', $defaults['inside_dhaka']['eta_en']),
            ]),
            'around_dhaka' => array_merge($defaults['around_dhaka'], [
                'charge' => $aroundCharge,
                'eta_en' => (string) SettingStore::get('settings_delivery-zones', 'eta_around_dhaka', $defaults['around_dhaka']['eta_en']),
            ]),
            'outside_dhaka' => array_merge($defaults['outside_dhaka'], [
                'charge' => $outsideCharge,
                'eta_en' => (string) SettingStore::get('settings_delivery-zones', 'eta_outside_dhaka', $defaults['outside_dhaka']['eta_en']),
            ]),
        ];
    }

    public static function deliveryCharge(string $zoneKey, int $subtotal = 0): int
    {
        // Check active Free Delivery Sales Booster rule first
        $freeDelivery = SalesBooster::query()
            ->where('type', 'free_delivery')
            ->where('is_active', true)
            ->whereNotNull('min_order_amount')
            ->orderBy('min_order_amount')
            ->first();

        if ($freeDelivery && $subtotal >= (int) $freeDelivery->min_order_amount) {
            return 0;
        }

        $zones = self::deliveryZones();

        return (int) ($zones[$zoneKey]['charge'] ?? $zones['inside_dhaka']['charge'] ?? 60);
    }

    /**
     * Single source of truth for coupon validation & discount calculation.
     *
     * @return array{valid: bool, discount: int, message: string, coupon: ?Coupon}
     */
    public static function validateCoupon(string $code, int $subtotal): array
    {
        $normalized = strtoupper(trim($code));
        if ($normalized === '') {
            return ['valid' => false, 'discount' => 0, 'message' => 'Enter a coupon code.', 'coupon' => null];
        }

        $coupon = Coupon::query()->where('code', $normalized)->first();

        if (! $coupon || ! $coupon->is_active) {
            return ['valid' => false, 'discount' => 0, 'message' => 'Invalid or inactive coupon code.', 'coupon' => null];
        }

        if ($coupon->expires_at && $coupon->expires_at->endOfDay()->isPast()) {
            return ['valid' => false, 'discount' => 0, 'message' => 'This coupon has expired.', 'coupon' => null];
        }

        if ($coupon->usage_limit !== null && $coupon->used_count >= $coupon->usage_limit) {
            return ['valid' => false, 'discount' => 0, 'message' => 'Coupon usage limit reached.', 'coupon' => null];
        }

        if ($subtotal < (int) $coupon->min_order_amount) {
            return [
                'valid' => false,
                'discount' => 0,
                'message' => 'Minimum order amount is ৳'.number_format((int) $coupon->min_order_amount).' for this coupon.',
                'coupon' => null,
            ];
        }

        $discount = $coupon->type === 'percent'
            ? (int) round(($subtotal * (int) $coupon->value) / 100)
            : (int) $coupon->value;

        $discount = max(0, min($subtotal, $discount));

        return [
            'valid' => true,
            'discount' => $discount,
            'message' => "Coupon {$coupon->code} applied (-৳".number_format($discount).').',
            'coupon' => $coupon,
        ];
    }

    public static function calculateTotals(int $unitPrice, int $qty, string $zoneKey, int $discount = 0): array
    {
        $subtotal = max(0, $unitPrice * max(1, $qty));
        $discount = max(0, min($subtotal, $discount));
        $afterDiscount = $subtotal - $discount;
        $deliveryCharge = self::deliveryCharge($zoneKey, $afterDiscount);

        return [
            'subtotal' => $subtotal,
            'discount' => $discount,
            'delivery_charge' => $deliveryCharge,
            'total' => $afterDiscount + $deliveryCharge,
        ];
    }

    public static function discountPercent(int $price, ?int $oldPrice): int
    {
        if (! $oldPrice || $oldPrice <= $price || $oldPrice <= 0) {
            return 0;
        }

        return (int) round((($oldPrice - $price) / $oldPrice) * 100);
    }

    public static function formatBdt(int|float $amount): string
    {
        $symbol = (string) SettingStore::get('settings_general', 'store_currency', config('dreambazar.currency.symbol', '৳'));

        return $symbol.number_format((float) $amount, 0, '.', ',');
    }
}
