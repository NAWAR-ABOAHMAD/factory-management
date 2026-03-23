<?php

namespace App\Filament\Concerns;

trait AccessesFactoryStaffPanel
{
    abstract protected static function getStaffPermission(): string;

    public static function canAccess(): bool
    {
        $user = auth()->user();
        if (! $user || filament()->getCurrentPanel()->getId() !== 'factory') {
            return false;
        }
        if (! $user->tenant_id || $user->isSuperAdmin()) {
            return false;
        }

        return $user->can(static::getStaffPermission());
    }
}
