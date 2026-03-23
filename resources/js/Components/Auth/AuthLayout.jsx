import React from 'react';
import { Link, usePage } from '@inertiajs/react';
import { useTranslation } from '@/hooks/useTranslation';

/** Matches Home.jsx: indigo primary + emerald accent */
const PRIMARY = '#4F46E5';
const SECONDARY = '#10B981';

const maxWidthClass = {
    md: 'max-w-md',
    lg: 'max-w-lg',
    xl: 'max-w-2xl',
};

/** Matches Home.jsx default footer */
const FOOTER_BG = '#1F2937';

/**
 * @param {object} props
 * @param {React.ReactNode} props.children
 * @param {string} [props.title]
 * @param {string} [props.subtitle]
 * @param {'md'|'lg'|'xl'} [props.maxWidth]
 */
export default function AuthLayout({ children, title, subtitle, maxWidth = 'md' }) {
    const { t, locale } = useTranslation();
    const isRTL = locale === 'ar';
    const { url, props } = usePage();
    const authUser = props?.auth?.user;
    const path = typeof url === 'string' ? url.split('?')[0] : '';
    const onLogin = path === '/login' || path.endsWith('/login');
    const onRegister = path === '/register' || path.endsWith('/register');

    const switchLanguage = (newLocale) => {
        window.location.href = `/language/${newLocale}`;
    };

    return (
        <div
            className="min-h-screen flex flex-col"
            dir={isRTL ? 'rtl' : 'ltr'}
            style={{
                background: `linear-gradient(165deg, ${PRIMARY}0d 0%, #fafafa 40%, ${SECONDARY}12 100%)`,
            }}
        >
            {/* Aligned with Home.jsx navigation */}
            <nav className="bg-white shadow-lg sticky top-0 z-50 border-b border-gray-100/80">
                <div className="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                    <div className="flex justify-between items-center h-20">
                        <Link href="/" className="flex items-center gap-3 min-w-0 group">
                            <div
                                className="w-12 h-12 rounded-xl flex items-center justify-center shadow-md shrink-0 transition-transform group-hover:scale-105"
                                style={{
                                    background: `linear-gradient(135deg, ${PRIMARY}, ${SECONDARY})`,
                                }}
                            >
                                <span className="text-2xl" aria-hidden>
                                    🏭
                                </span>
                            </div>
                            <span
                                className="text-xl sm:text-2xl font-bold tracking-tight truncate"
                                style={{
                                    background: `linear-gradient(to right, ${PRIMARY}, ${SECONDARY})`,
                                    WebkitBackgroundClip: 'text',
                                    WebkitTextFillColor: 'transparent',
                                    backgroundClip: 'text',
                                }}
                            >
                                {t('Factory Management System')}
                            </span>
                        </Link>

                        <div className="flex items-center gap-2 sm:gap-4 shrink-0">
                            <Link
                                href="/"
                                className="hidden sm:inline-flex text-sm font-medium text-gray-700 hover:text-indigo-600 px-3 py-2 rounded-lg transition-colors"
                            >
                                {t('Home')}
                            </Link>

                            {authUser ? (
                                <Link
                                    href="/dashboard"
                                    className="text-white px-4 sm:px-6 py-2.5 rounded-lg text-sm font-medium shadow-md hover:shadow-lg transition-all hover:opacity-95"
                                    style={{ backgroundColor: PRIMARY }}
                                >
                                    {t('Dashboard')}
                                </Link>
                            ) : onLogin ? (
                                <Link
                                    href="/register"
                                    className="text-white px-4 sm:px-6 py-2.5 rounded-lg text-sm font-medium shadow-md hover:shadow-lg transition-all hover:opacity-95"
                                    style={{ backgroundColor: PRIMARY }}
                                >
                                    {t('Register')}
                                </Link>
                            ) : onRegister ? (
                                <Link
                                    href="/login"
                                    className="text-white px-4 sm:px-6 py-2.5 rounded-lg text-sm font-medium shadow-md hover:shadow-lg transition-all hover:opacity-95"
                                    style={{ backgroundColor: PRIMARY }}
                                >
                                    {t('Login')}
                                </Link>
                            ) : (
                                <>
                                    <Link
                                        href="/login"
                                        className="text-sm font-medium px-3 py-2 rounded-lg transition-colors"
                                        style={{ color: PRIMARY }}
                                    >
                                        {t('Login')}
                                    </Link>
                                    <Link
                                        href="/register"
                                        className="text-white px-4 sm:px-6 py-2.5 rounded-lg text-sm font-medium shadow-md hover:shadow-lg transition-all hover:opacity-95"
                                        style={{ backgroundColor: PRIMARY }}
                                    >
                                        {t('Register')}
                                    </Link>
                                </>
                            )}

                            <div className="flex rounded-lg p-1 bg-gray-100 border border-gray-200/80">
                                <button
                                    type="button"
                                    onClick={() => switchLanguage('ar')}
                                    className={`px-3 py-1.5 text-sm font-medium rounded-md transition-all ${
                                        locale === 'ar'
                                            ? 'text-white shadow-md'
                                            : 'text-gray-700 hover:bg-gray-200'
                                    }`}
                                    style={locale === 'ar' ? { backgroundColor: PRIMARY } : {}}
                                >
                                    {t('Arabic')}
                                </button>
                                <button
                                    type="button"
                                    onClick={() => switchLanguage('en')}
                                    className={`px-3 py-1.5 text-sm font-medium rounded-md transition-all ${
                                        locale === 'en'
                                            ? 'text-white shadow-md'
                                            : 'text-gray-700 hover:bg-gray-200'
                                    }`}
                                    style={locale === 'en' ? { backgroundColor: PRIMARY } : {}}
                                >
                                    {t('English')}
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </nav>

            <main className="flex-1 flex flex-col items-center justify-center px-4 py-10 sm:py-14">
                <div className={`w-full ${maxWidthClass[maxWidth] || maxWidthClass.md}`}>
                    {(title || subtitle) && (
                        <div className="text-center mb-8 sm:mb-10">
                            {title && (
                                <h1 className="text-3xl sm:text-4xl font-extrabold text-gray-900 tracking-tight mb-2">
                                    {title}
                                </h1>
                            )}
                            {subtitle && (
                                <p className="text-base text-gray-600 max-w-lg mx-auto leading-relaxed">{subtitle}</p>
                            )}
                        </div>
                    )}

                    <div className="bg-white/95 backdrop-blur-sm rounded-2xl shadow-xl shadow-gray-200/50 ring-1 ring-gray-200/70 p-6 sm:p-8 lg:p-10">
                        {children}
                    </div>
                </div>
            </main>

            {/* Aligned with Home.jsx footer */}
            <footer className="mt-auto" style={{ backgroundColor: FOOTER_BG, color: '#FFFFFF' }}>
                <div className="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10 sm:py-12">
                    <div className="text-center">
                        <div
                            className="inline-flex h-14 w-14 items-center justify-center rounded-2xl text-2xl shadow-lg mb-4"
                            style={{
                                background: `linear-gradient(135deg, ${PRIMARY}, ${SECONDARY})`,
                            }}
                            aria-hidden
                        >
                            🏭
                        </div>
                        <h3 className="text-xl sm:text-2xl font-bold mb-3">{t('Factory Management System')}</h3>
                        <p className="mb-8 text-sm sm:text-base opacity-80 max-w-xl mx-auto leading-relaxed">
                            {t('Your complete solution for factory operations')}
                        </p>
                        <div className="flex flex-wrap justify-center gap-x-6 gap-y-2 text-sm">
                            <Link href="/" className="opacity-80 hover:opacity-100 transition-opacity">
                                {t('Home')}
                            </Link>
                            <Link href="/login" className="opacity-80 hover:opacity-100 transition-opacity">
                                {t('Login')}
                            </Link>
                            <Link href="/register" className="opacity-80 hover:opacity-100 transition-opacity">
                                {t('Register')}
                            </Link>
                        </div>
                        <p className="opacity-55 mt-8 text-xs sm:text-sm">
                            © {new Date().getFullYear()} {t('Factory Management System')}. {t('All rights reserved')}.
                        </p>
                    </div>
                </div>
            </footer>
        </div>
    );
}

export { PRIMARY, SECONDARY };
