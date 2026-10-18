<x-filament-panels::page>
    <p class="text-sm text-gray-500 dark:text-gray-400">
        {{ app()->getLocale() === 'ar'
            ? 'ملخص المخزون والإنتاج والمبيعات للمستأجر الحالي.'
            : 'Inventory, production, and sales summary for the current factory.' }}
    </p>
</x-filament-panels::page>
