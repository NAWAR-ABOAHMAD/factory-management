<?php

namespace App\Support;

/**
 * Operational tenant for factory data (inventory, products, orders, production).
 * Never uses preview session / query-string tenant — only the authenticated factory user,
 * or an explicit override for seeders/console.
 */
final class TenantContext
{
    private static ?int $forcedId = null;

    public static function id(): ?int
    {
        if (self::$forcedId !== null) {
            return self::$forcedId;
        }

        $user = auth()->user();
        if ($user && $user->tenant_id && ! $user->isSuperAdmin()) {
            return (int) $user->tenant_id;
        }

        return null;
    }

    public static function set(?int $id): void
    {
        self::$forcedId = $id;
    }

    public static function reset(): void
    {
        self::$forcedId = null;
    }

    public static function using(int $id, callable $callback): mixed
    {
        $previous = self::$forcedId;
        self::$forcedId = $id;
        try {
            return $callback();
        } finally {
            self::$forcedId = $previous;
        }
    }
}
