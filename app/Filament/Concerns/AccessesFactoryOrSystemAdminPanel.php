<?php

namespace App\Filament\Concerns;

trait AccessesFactoryOrSystemAdminPanel
{
    abstract protected static function getFactoryViewPermission(): string;

    /**
     * Operational resources (materials, products, …) appear only on the factory panel.
     * The admin panel is reserved for system-wide settings (tenants, codes, pages, …).
     */
    public static function canAccess(): bool
    {
        $user = auth()->user();
        if (! $user) {
            return false;
        }

        if (filament()->getCurrentPanel()->getId() !== 'factory') {
            return false;
        }

        if (! $user->tenant_id || $user->isSuperAdmin()) {
            return false;
        }

        return $user->can(static::getFactoryViewPermission());
    }
}
