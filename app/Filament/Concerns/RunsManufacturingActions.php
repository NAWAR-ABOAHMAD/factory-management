<?php

namespace App\Filament\Concerns;

use App\Exceptions\ManufacturingException;
use Filament\Notifications\Notification;

trait RunsManufacturingActions
{
    protected function runManufacturing(callable $callback, string $successAr, string $successEn): bool
    {
        try {
            $callback();

            Notification::make()
                ->title(app()->getLocale() === 'ar' ? $successAr : $successEn)
                ->success()
                ->send();

            return true;
        } catch (ManufacturingException $e) {
            Notification::make()
                ->title($e->getMessage())
                ->danger()
                ->send();

            return false;
        }
    }
}
