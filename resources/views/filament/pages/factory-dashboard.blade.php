<x-filament-panels::page class="fi-dashboard-page">
    <div class="mb-6 rounded-xl bg-white p-6 shadow-sm ring-1 ring-gray-950/5 dark:bg-gray-900 dark:ring-white/10">
        <h2 class="text-lg font-semibold text-gray-950 dark:text-white">
            {{ app()->getLocale() === 'ar' ? 'لوحة المصنع' : 'Factory dashboard' }}
        </h2>
        <p class="mt-2 text-sm text-gray-600 dark:text-gray-400">
            {{ app()->getLocale() === 'ar'
                ? 'دورة العمل: شراء مواد → أمر عمل → جودة → مخزون تام → بيع وفاتورة.'
                : 'Flow: purchase materials → work order → quality → finished goods → sales and invoice.' }}
        </p>
        <div class="mt-4 flex flex-wrap gap-3 text-sm">
            <a href="{{ url('/factory/work-orders') }}" class="font-medium text-primary-600 hover:underline">
                {{ app()->getLocale() === 'ar' ? 'أوامر العمل' : 'Work orders' }}
            </a>
            <a href="{{ url('/factory/sales-orders') }}" class="font-medium text-primary-600 hover:underline">
                {{ app()->getLocale() === 'ar' ? 'طلبات البيع' : 'Sales orders' }}
            </a>
            <a href="{{ url('/factory/factory-reports') }}" class="font-medium text-primary-600 hover:underline">
                {{ app()->getLocale() === 'ar' ? 'التقارير' : 'Reports' }}
            </a>
        </div>
    </div>

    <x-filament-widgets::widgets
        :columns="$this->getColumns()"
        :widgets="$this->getVisibleWidgets()"
    />
</x-filament-panels::page>
