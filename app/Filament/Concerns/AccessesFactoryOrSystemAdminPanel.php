<?php

namespace App\Filament\Concerns;

use Illuminate\Database\Eloquent\Model;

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

    public static function canCreate(): bool
    {
        return static::factoryCan('create');
    }

    public static function canEdit(Model $record): bool
    {
        return static::factoryCan('edit');
    }

    public static function canDelete(Model $record): bool
    {
        return static::factoryCan('delete');
    }

    public static function canDeleteAny(): bool
    {
        return static::factoryCan('delete');
    }

    protected static function factoryCan(string $action): bool
    {
        $user = auth()->user();
        if (! $user || ! static::canAccess()) {
            return false;
        }

        $permission = preg_replace('/^view\s+/', $action.' ', static::getFactoryViewPermission());

        return $user->can($permission);
    }
}
