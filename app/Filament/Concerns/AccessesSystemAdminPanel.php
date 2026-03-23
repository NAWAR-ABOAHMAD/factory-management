<?php

namespace App\Filament\Concerns;

trait AccessesSystemAdminPanel
{
    public static function canAccess(): bool
    {
        $user = auth()->user();

        return $user?->isSuperAdmin() === true
            && filament()->getCurrentPanel()->getId() === 'admin';
    }
}
