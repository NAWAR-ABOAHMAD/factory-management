<x-filament-panels::page class="fi-dashboard-page">
    <div class="mb-6 rounded-xl bg-white p-6 shadow-sm ring-1 ring-gray-950/5 dark:bg-gray-900 dark:ring-white/10">
        <h2 class="text-lg font-semibold text-gray-950 dark:text-white">
            {{ app()->getLocale() === 'ar' ? 'مرحباً بك في إدارة النظام' : 'Welcome to system administration' }}
        </h2>
        <p class="mt-2 text-sm text-gray-600 dark:text-gray-400">
            {{ app()->getLocale() === 'ar'
                ? 'من هنا تدير المصانع، طلبات التسجيل، رموز الدعوة، وصفحات المحتوى.'
                : 'Manage factories, registration requests, invite codes, and CMS pages from here.' }}
        </p>
        <div class="mt-4 flex flex-wrap gap-3 text-sm">
            <a href="{{ url('/admin/tenants') }}" class="font-medium text-primary-600 hover:underline">
                {{ app()->getLocale() === 'ar' ? 'المصانع' : 'Factories' }}
            </a>
            <a href="{{ url('/admin/tenant-registration-requests') }}" class="font-medium text-primary-600 hover:underline">
                {{ app()->getLocale() === 'ar' ? 'طلبات التسجيل' : 'Registration requests' }}
            </a>
            <a href="{{ url('/admin/pages') }}" class="font-medium text-primary-600 hover:underline">
                {{ app()->getLocale() === 'ar' ? 'الصفحات' : 'Pages' }}
            </a>
        </div>
    </div>

    <x-filament-widgets::widgets
        :columns="$this->getColumns()"
        :widgets="$this->getVisibleWidgets()"
    />
</x-filament-panels::page>
