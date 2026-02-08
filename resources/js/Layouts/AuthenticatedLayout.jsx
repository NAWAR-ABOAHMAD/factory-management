import React from 'react';
import { Link, useForm, usePage } from '@inertiajs/react';
import { useTranslation } from '@/hooks/useTranslation';
import FlashMessage from '@/Components/FlashMessage';

export default function AuthenticatedLayout({ children }) {
    const { t, locale } = useTranslation();
    const { auth } = usePage().props;
    const { post } = useForm();

    const handleLogout = (e) => {
        e.preventDefault();
        post('/logout');
    };

    const switchLanguage = (newLocale) => {
        window.location.href = `/language/${newLocale}`;
    };

    return (
        <div className="min-h-screen bg-gray-50">
            <nav className="bg-white shadow-lg sticky top-0 z-50">
                <div className="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                    <div className="flex justify-between h-20">
                        <div className="flex items-center">
                            <div className="flex-shrink-0 flex items-center">
                                <Link href="/dashboard" className="flex items-center space-x-2 group">
                                    <div className="w-10 h-10 bg-indigo-600 rounded-xl flex items-center justify-center group-hover:bg-indigo-700 transition-colors">
                                        <span className="text-2xl">🏭</span>
                                    </div>
                                    <span className="text-xl font-bold bg-gradient-to-r from-indigo-600 to-purple-600 bg-clip-text text-transparent">
                                        {t('Factory Management System')}
                                    </span>
                                </Link>
                            </div>
                            <div className="hidden space-x-1 sm:ml-10 sm:flex">
                                <Link
                                    href="/dashboard"
                                    className="inline-flex items-center px-4 py-2 rounded-lg text-sm font-medium leading-5 text-gray-700 hover:text-indigo-600 hover:bg-indigo-50 focus:outline-none focus:text-indigo-600 focus:bg-indigo-50 transition-all"
                                >
                                    📊 {t('Dashboard')}
                                </Link>
                                <Link
                                    href="/raw-materials"
                                    className="inline-flex items-center px-4 py-2 rounded-lg text-sm font-medium leading-5 text-gray-700 hover:text-indigo-600 hover:bg-indigo-50 focus:outline-none focus:text-indigo-600 focus:bg-indigo-50 transition-all"
                                >
                                    📦 {t('Raw Materials')}
                                </Link>
                                <Link
                                    href="/products"
                                    className="inline-flex items-center px-4 py-2 rounded-lg text-sm font-medium leading-5 text-gray-700 hover:text-indigo-600 hover:bg-indigo-50 focus:outline-none focus:text-indigo-600 focus:bg-indigo-50 transition-all"
                                >
                                    🏷️ {t('Products')}
                                </Link>
                                <Link
                                    href="/production/plan"
                                    className="inline-flex items-center px-4 py-2 rounded-lg text-sm font-medium leading-5 text-gray-700 hover:text-indigo-600 hover:bg-indigo-50 focus:outline-none focus:text-indigo-600 focus:bg-indigo-50 transition-all"
                                >
                                    🏭 {t('Production')}
                                </Link>
                                <Link
                                    href="/orders"
                                    className="inline-flex items-center px-4 py-2 rounded-lg text-sm font-medium leading-5 text-gray-700 hover:text-indigo-600 hover:bg-indigo-50 focus:outline-none focus:text-indigo-600 focus:bg-indigo-50 transition-all"
                                >
                                    📋 {t('Orders')}
                                </Link>
                            </div>
                        </div>
                        <div className="flex items-center space-x-4">
                            {/* Language Switcher */}
                            <div className="flex items-center space-x-1 bg-gray-100 rounded-lg p-1">
                                <button
                                    onClick={() => switchLanguage('ar')}
                                    className={`px-3 py-1.5 text-sm font-medium rounded-md transition-all ${
                                        locale === 'ar' 
                                            ? 'bg-indigo-600 text-white shadow-md' 
                                            : 'text-gray-700 hover:bg-gray-200'
                                    }`}
                                >
                                    {t('Arabic')}
                                </button>
                                <button
                                    onClick={() => switchLanguage('en')}
                                    className={`px-3 py-1.5 text-sm font-medium rounded-md transition-all ${
                                        locale === 'en' 
                                            ? 'bg-indigo-600 text-white shadow-md' 
                                            : 'text-gray-700 hover:bg-gray-200'
                                    }`}
                                >
                                    {t('English')}
                                </button>
                            </div>
                            {/* User Menu */}
                            {auth.user && (
                                <div className="flex items-center space-x-3 pl-4 border-l border-gray-200">
                                    <div className="flex items-center space-x-2">
                                        <div className="w-8 h-8 bg-indigo-600 rounded-full flex items-center justify-center text-white font-semibold text-sm">
                                            {auth.user.name.charAt(0).toUpperCase()}
                                        </div>
                                        <span className="text-sm font-medium text-gray-700 hidden md:block">{auth.user.name}</span>
                                    </div>
                                    <form onSubmit={handleLogout}>
                                        <button
                                            type="submit"
                                            className="text-sm font-medium text-gray-700 hover:text-red-600 transition-colors px-3 py-2 rounded-lg hover:bg-red-50"
                                        >
                                            {t('Logout')}
                                        </button>
                                    </form>
                                </div>
                            )}
                        </div>
                    </div>
                </div>
            </nav>
            <FlashMessage />
            <main>{children}</main>
        </div>
    );
}

