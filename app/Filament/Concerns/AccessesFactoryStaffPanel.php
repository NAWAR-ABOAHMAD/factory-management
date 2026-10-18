<?php

namespace App\Filament\Concerns;

use Illuminate\Database\Eloquent\Model;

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

    public static function canCreate(): bool
    {
        return static::canAccess();
    }

    public static function canEdit(Model $record): bool
    {
        return static::canAccess();
    }

    public static function canDelete(Model $record): bool
    {
        return static::canAccess();
    }

    public static function canDeleteAny(): bool
    {
        return static::canAccess();
    }
}
