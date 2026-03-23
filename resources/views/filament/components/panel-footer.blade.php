@php
    $panelId = filament()->getId();
    $isAdmin = $panelId === 'admin';
@endphp

<footer
    class="fi-panel-footer border-t border-gray-200 bg-gray-900 text-gray-300 dark:border-gray-800 dark:bg-gray-950"
>
    <div
        class="mx-auto flex max-w-7xl flex-col gap-3 px-4 py-4 sm:flex-row sm:items-center sm:justify-between sm:px-6 lg:px-8"
    >
        <div class="flex min-w-0 flex-col gap-1 sm:flex-row sm:items-center sm:gap-3">
            <span class="inline-flex h-9 w-9 shrink-0 items-center justify-center rounded-lg text-lg shadow-sm" style="background: linear-gradient(135deg, #4f46e5, #10b981);" aria-hidden="true">🏭</span>
            <div class="min-w-0 text-start">
                <p class="truncate text-sm font-semibold text-white">
                    {{ filament()->getBrandName() }}
                </p>
                <p class="text-xs text-gray-400">
                    @if ($isAdmin)
                        {{ __('System administration panel') }}
                    @else
                        {{ __('Factory operations panel') }}
                    @endif
                </p>
            </div>
        </div>

        <div class="flex flex-wrap items-center gap-x-5 gap-y-2 text-xs sm:text-sm">
            <a
                href="{{ url('/') }}"
                class="font-medium text-emerald-400 transition hover:text-emerald-300"
            >
                {{ __('Public site') }}
            </a>
            <span class="hidden text-gray-600 sm:inline" aria-hidden="true">|</span>
            <span class="text-gray-500">
                © {{ date('Y') }}
                {{ __('Factory Management System') }}.
                {{ __('All rights reserved') }}
            </span>
        </div>
    </div>
</footer>
