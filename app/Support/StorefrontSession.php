<?php

namespace App\Support;

class StorefrontSession
{
    public const CART_KEY = 'dreambazar.cart';
    public const WISHLIST_KEY = 'dreambazar.wishlist';
    public const ORDERS_KEY = 'dreambazar.demo_orders';

    /**
     * @return array<int, array<string, mixed>>
     */
    public static function cart(): array
    {
        $raw = session()->get(self::CART_KEY, []);

        return is_array($raw) ? array_values($raw) : [];
    }

    public static function cartCount(): int
    {
        return (int) collect(self::cart())->sum('qty');
    }

    public static function cartSubtotal(): int
    {
        return (int) collect(self::cart())->sum(fn (array $item) => (int) $item['price'] * (int) $item['qty']);
    }

    /**
     * @return array<int, int>
     */
    public static function wishlist(): array
    {
        $raw = session()->get(self::WISHLIST_KEY, []);

        return is_array($raw) ? array_values(array_map('intval', $raw)) : [];
    }

    public static function wishlistCount(): int
    {
        return count(self::wishlist());
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    public static function sessionOrders(): array
    {
        $raw = session()->get(self::ORDERS_KEY, []);

        return is_array($raw) ? array_values($raw) : [];
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    public static function allOrders(): array
    {
        return array_merge(self::sessionOrders(), DemoCatalog::demoOrders());
    }
}
