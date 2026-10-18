import React from 'react';
import { Link, usePage } from '@inertiajs/react';
import { useTranslation } from '@/hooks/useTranslation';

export default function Page({ page, pages, settings, tenant, homeUrl = '/', platformHomeUrl = '/' }) {
    const { t, locale } = useTranslation();
    const { auth } = usePage().props;
    const isRTL = locale === 'ar';

    const switchLanguage = (newLocale) => {
        window.location.href = `/language/${newLocale}`;
    };

    // Get settings or use defaults
    const primaryColor = settings?.primary_color || '#4F46E5';
    const secondaryColor = settings?.secondary_color || '#10B981';
    const footerBgColor = settings?.footer_background_color || '#1F2937';
    const footerTextColor = settings?.footer_text_color || '#FFFFFF';
    const footerText = settings?.footer_text || t('Your complete solution for factory operations');
    const heroLogo = settings?.hero_logo;
    const brandName = tenant?.name || t('Factory Management System');
    const [menuOpen, setMenuOpen] = React.useState(false);

    return (
        <div className="min-h-screen" dir={isRTL ? 'rtl' : 'ltr'}>
            {/* Navigation */}
            <nav className="bg-white shadow-lg sticky top-0 z-50">
                <div className="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                    <div className="flex justify-between h-20">
                        <div className="flex items-center">
                            <Link href={homeUrl} className="flex items-center space-x-3">
                                {heroLogo && (
                                    <img src={`/storage/${heroLogo}`} alt="Logo" className="h-12 w-auto" />
                                )}
                                <h1 className="text-2xl font-bold" style={{ 
                                    background: `linear-gradient(to right, ${primaryColor}, ${secondaryColor})`,
                                    WebkitBackgroundClip: 'text',
                                    WebkitTextFillColor: 'transparent'
                                }}>
                                    {heroLogo ? '' : '🏭'} {brandName}
                                </h1>
                            </Link>
                        </div>
                        <div className="flex items-center space-x-4">
                            {/* Navigation Links */}
                            <div className="hidden md:flex items-center space-x-4">
                                <Link href={homeUrl} className="text-gray-700 hover:text-indigo-600 px-4 py-2 rounded-lg text-sm font-medium transition-colors">
                                    {t('Home')}
                                </Link>
                                {pages && pages.map((navPage) => (
                                    <Link
                                        key={navPage.id}
                                        href={`/page/${navPage.slug}`}
                                        className={`px-4 py-2 rounded-lg text-sm font-medium transition-colors ${
                                            page?.slug === navPage.slug
                                                ? 'text-white'
                                                : 'text-gray-700 hover:text-indigo-600'
                                        }`}
                                        style={page?.slug === navPage.slug ? { backgroundColor: primaryColor } : {}}
                                    >
                                        {navPage.title}
                                    </Link>
                                ))}
                            </div>
                            <button type="button" className="md:hidden rounded-lg border px-3 py-2 text-sm" onClick={() => setMenuOpen((o) => !o)}>
                                {t('Menu')}
                            </button>
                            
                            {/* Language Switcher */}
                            <div className="flex items-center space-x-2 bg-gray-100 rounded-lg p-1">
                                <button
                                    onClick={() => switchLanguage('ar')}
                                    className={`px-3 py-1.5 text-sm font-medium rounded-md transition-all ${
                                        locale === 'ar' 
                                            ? 'text-white shadow-md' 
                                            : 'text-gray-700 hover:bg-gray-200'
                                    }`}
                                    style={locale === 'ar' ? { backgroundColor: primaryColor } : {}}
                                >
                                    {t('Arabic')}
                                </button>
                                <button
                                    onClick={() => switchLanguage('en')}
                                    className={`px-3 py-1.5 text-sm font-medium rounded-md transition-all ${
                                        locale === 'en' 
                                            ? 'text-white shadow-md' 
                                            : 'text-gray-700 hover:bg-gray-200'
                                    }`}
                                    style={locale === 'en' ? { backgroundColor: primaryColor } : {}}
                                >
                                    {t('English')}
                                </button>
                            </div>
                            
                            {auth?.user ? (
                                <Link
                                    href="/dashboard"
                                    className="text-white px-6 py-2.5 rounded-lg text-sm font-medium shadow-md hover:shadow-lg transition-all"
                                    style={{ backgroundColor: primaryColor }}
                                    onMouseEnter={(e) => e.target.style.opacity = '0.9'}
                                    onMouseLeave={(e) => e.target.style.opacity = '1'}
                                >
                                    {t('Dashboard')}
                                </Link>
                            ) : (
                                <>
                                    <Link
                                        href="/login"
                                        className="px-4 py-2 rounded-lg text-sm font-medium transition-colors"
                                        style={{ color: primaryColor }}
                                    >
                                        {t('Login')}
                                    </Link>
                                    <Link
                                        href="/register"
                                        className="text-white px-6 py-2.5 rounded-lg text-sm font-medium shadow-md hover:shadow-lg transition-all"
                                        style={{ backgroundColor: primaryColor }}
                                        onMouseEnter={(e) => e.target.style.opacity = '0.9'}
                                        onMouseLeave={(e) => e.target.style.opacity = '1'}
                                    >
                                        {t('Register')}
                                    </Link>
                                </>
                            )}
                        </div>
                    </div>
                </div>
                {menuOpen && (
                    <div className="md:hidden px-4 pb-4 space-y-1">
                        <Link href={homeUrl} className="block py-2 text-sm text-gray-700" onClick={() => setMenuOpen(false)}>{t('Home')}</Link>
                        {pages && pages.map((navPage) => (
                            <Link key={navPage.id} href={`/page/${navPage.slug}`} className="block py-2 text-sm text-gray-700" onClick={() => setMenuOpen(false)}>
                                {navPage.title}
                            </Link>
                        ))}
                    </div>
                )}
            </nav>

            {/* Page Content */}
            <div className="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
                <article className="bg-white rounded-2xl shadow-lg p-8 md:p-12">
                    <h1 className="text-4xl md:text-5xl font-bold text-gray-900 mb-6">
                        {page.title}
                    </h1>
                    
                    {page.content && (
                        <div 
                            className="prose prose-lg max-w-none"
                            dangerouslySetInnerHTML={{ __html: page.content }}
                        />
                    )}

                    {/* Dynamic Sections */}
                    {page.sections && page.sections.length > 0 && (
                        <div className="mt-12 space-y-12">
                            {page.sections.map((section, index) => (
                                <section key={index} className="border-t pt-8">
                                    {section.title && (
                                        <h2 className="text-3xl font-bold text-gray-900 mb-4">
                                            {section.title}
                                        </h2>
                                    )}
                                    {section.image && (
                                        <img 
                                            src={`/storage/${section.image}`} 
                                            alt={section.title || 'Section Image'} 
                                            className="rounded-lg mb-6 w-full"
                                        />
                                    )}
                                    {section.content && (
                                        <div 
                                            className="prose prose-lg max-w-none"
                                            dangerouslySetInnerHTML={{ __html: section.content }}
                                        />
                                    )}
                                </section>
                            ))}
                        </div>
                    )}
                </article>
            </div>

            {/* Footer */}
            <footer className="mt-32" style={{ backgroundColor: footerBgColor, color: footerTextColor }}>
                <div className="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
                    <div className="text-center">
                        {heroLogo && (
                            <img src={`/storage/${heroLogo}`} alt="Logo" className="h-16 w-auto mx-auto mb-4" />
                        )}
                        <h3 className="text-2xl font-bold mb-4">{brandName}</h3>
                        <p className="mb-6 opacity-80">{footerText}</p>
                        <div className="flex justify-center space-x-6">
                            <Link href={homeUrl} className="opacity-70 hover:opacity-100 transition-opacity">
                                {t('Home')}
                            </Link>
                            {pages && pages.map((navPage) => (
                                <Link
                                    key={navPage.id}
                                    href={`/page/${navPage.slug}`}
                                    className="opacity-70 hover:opacity-100 transition-opacity"
                                >
                                    {navPage.title}
                                </Link>
                            ))}
                            <Link href="/login" className="opacity-70 hover:opacity-100 transition-opacity">
                                {t('Login')}
                            </Link>
                            <Link href="/register" className="opacity-70 hover:opacity-100 transition-opacity">
                                {t('Register')}
                            </Link>
                        </div>
                        <p className="opacity-60 mt-8 text-sm">
                            © {new Date().getFullYear()} {brandName}. {t('All rights reserved')}.
                        </p>
                    </div>
                </div>
            </footer>
        </div>
    );
}

