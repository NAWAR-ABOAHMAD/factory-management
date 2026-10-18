<?php

namespace App\Support;

final class FactoryNav
{
    public static function inventory(): string
    {
        return app()->getLocale() === 'ar' ? 'المخزون' : 'Inventory';
    }

    public static function purchasing(): string
    {
        return app()->getLocale() === 'ar' ? 'المشتريات' : 'Purchasing';
    }

    public static function sales(): string
    {
        return app()->getLocale() === 'ar' ? 'المبيعات' : 'Sales';
    }

    public static function mes(): string
    {
        return app()->getLocale() === 'ar' ? 'الإنتاج (MES)' : 'Production (MES)';
    }

    public static function reports(): string
    {
        return app()->getLocale() === 'ar' ? 'التقارير' : 'Reports';
    }
}
