import React from 'react';
import { Link, usePage } from '@inertiajs/react';
import { useTranslation } from '@/hooks/useTranslation';

export default function TenantHome({ settings, pages, tenant, homeUrl = '/', platformHomeUrl = '/' }) {
    const { t, locale } = useTranslation();
    const { auth } = usePage().props;
    const isRTL = locale === 'ar';

    const switchLanguage = (newLocale) => {
        window.location.href = `/language/${newLocale}`;
    };

    // Get settings or use defaults
    const heroTitle = settings?.hero_title || t('Welcome to Factory Management');
    const heroSubtitle = settings?.hero_subtitle || t('Manage your factory efficiently');
    const heroDescription = settings?.hero_description || t('Streamline your operations with our comprehensive factory management system. Track materials, monitor production, manage orders, and generate insights.');
    const heroLogo = settings?.hero_logo;
    const heroBgColor = settings?.hero_background_color || '#4F46E5';
    const heroTextColor = settings?.hero_text_color || '#FFFFFF';
    const primaryColor = settings?.primary_color || '#4F46E5';
    const secondaryColor = settings?.secondary_color || '#10B981';
    const features = settings?.features || [];
    const stats = settings?.stats || [];
    const showFeatures = settings?.show_features !== false;
    const showStats = settings?.show_stats !== false;
    const showAbout = settings?.show_about !== false;
    const aboutTitle = settings?.about_title;
    const aboutContent = settings?.about_content;
    const aboutImage = settings?.about_image;
    const footerText = settings?.footer_text || t('Your complete solution for factory operations');
    const footerBgColor = settings?.footer_background_color || '#1F2937';
    const footerTextColor = settings?.footer_text_color || '#FFFFFF';

    const factoryName = tenant?.name || t('Factory Name');
    const [menuOpen, setMenuOpen] = React.useState(false);

    return (
        <div className="min-h-screen" dir={isRTL ? 'rtl' : 'ltr'} style={{ background: `linear-gradient(to bottom right, ${heroBgColor}15, ${primaryColor}15)` }}>
            <div className="bg-slate-900/90 text-slate-200 text-center py-2 text-sm">
                <Link href={platformHomeUrl} className="text-indigo-300 hover:text-white underline-offset-2 hover:underline font-medium">
                    {t('Back to platform home')}
                </Link>
            </div>
            {/* Navigation */}
            <nav className="bg-white shadow-lg sticky top-0 z-50">
                <div className="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                    <div className="flex justify-between h-20">
                        <div className="flex items-center">
                            <div className="shrink-0 flex items-center space-x-3">
                                {heroLogo && (
                                    <img src={`/storage/${heroLogo}`} alt="Logo" className="h-12 w-auto" />
                                )}
                                <h1 className="text-2xl font-bold" style={{
                                    background: `linear-gradient(to right, ${primaryColor}, ${secondaryColor})`,
                                    WebkitBackgroundClip: 'text',
                                    WebkitTextFillColor: 'transparent'
                                }}>
                                    {heroLogo ? '' : '🏭 '}{factoryName}
                                </h1>
                            </div>
                        </div>
                        <div className="flex items-center space-x-4">
                            {/* Navigation Links */}
                            <div className="hidden md:flex items-center space-x-4">
                                {pages && pages.map((page) => (
                                    <Link
                                        key={page.id}
                                        href={`/page/${page.slug}`}
                                        className="text-gray-700 hover:text-indigo-600 px-4 py-2 rounded-lg text-sm font-medium transition-colors"
                                    >
                                        {page.title}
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
                        {pages && pages.map((page) => (
                            <Link key={page.id} href={`/page/${page.slug}`} className="block py-2 text-sm text-gray-700" onClick={() => setMenuOpen(false)}>
                                {page.title}
                            </Link>
                        ))}
                    </div>
                )}
            </nav>

            {/* Hero Section */}
            <div className="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div
                    className="py-24 rounded-3xl my-8"
                    style={{
                        backgroundColor: heroBgColor,
                        color: heroTextColor
                    }}
                >
                    <div className="text-center">
                        {heroLogo && (
                            <div className="mb-6">
                                <img src={`/storage/${heroLogo}`} alt="Logo" className="h-24 w-auto mx-auto mb-4" />
                            </div>
                        )}
                        <div className="mb-6">
                            <span
                                className="inline-block px-4 py-2 rounded-full text-sm font-semibold mb-4"
                                style={{
                                    backgroundColor: `${heroTextColor}20`,
                                    color: heroTextColor
                                }}
                            >
                                {heroSubtitle}
                            </span>
                        </div>
                        <h1 className="text-6xl font-extrabold mb-6 leading-tight" style={{ color: heroTextColor }}>
                            {heroTitle}
                        </h1>
                        <p className="text-lg mb-12 max-w-2xl mx-auto opacity-80" style={{ color: heroTextColor }}>
                            {heroDescription}
                        </p>
                        <div className="flex justify-center space-x-4">
                            {!auth?.user && (
                                <>
                                    <Link
                                        href="/register"
                                        className="text-white px-10 py-4 rounded-xl text-lg font-semibold shadow-xl hover:shadow-2xl transform hover:-translate-y-1 transition-all duration-200"
                                        style={{ backgroundColor: secondaryColor }}
                                        onMouseEnter={(e) => e.target.style.opacity = '0.9'}
                                        onMouseLeave={(e) => e.target.style.opacity = '1'}
                                    >
                                        {t('Get Started')}
                                    </Link>
                                    <Link
                                        href="/login"
                                        className="px-10 py-4 rounded-xl text-lg font-semibold border-2 shadow-lg hover:shadow-xl transform hover:-translate-y-1 transition-all duration-200"
                                        style={{
                                            backgroundColor: 'white',
                                            color: heroBgColor,
                                            borderColor: heroTextColor
                                        }}
                                    >
                                        {t('Login')}
                                    </Link>
                                </>
                            )}
                            {auth?.user && (
                                <Link
                                    href="/dashboard"
                                    className="text-white px-10 py-4 rounded-xl text-lg font-semibold shadow-xl hover:shadow-2xl transform hover:-translate-y-1 transition-all duration-200"
                                    style={{ backgroundColor: secondaryColor }}
                                    onMouseEnter={(e) => e.target.style.opacity = '0.9'}
                                    onMouseLeave={(e) => e.target.style.opacity = '1'}
                                >
                                    {t('Go to Dashboard')}
                                </Link>
                            )}
                        </div>
                    </div>
                </div>

                {/* Features Section */}
                {showFeatures && features.length > 0 && (
                    <div className="mt-32 grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8">
                        {features.map((feature, index) => (
                            <div key={index} className="bg-white p-8 rounded-2xl shadow-lg hover:shadow-2xl transform hover:-translate-y-2 transition-all duration-300 border border-gray-100">
                                <div
                                    className="w-16 h-16 rounded-xl flex items-center justify-center mb-6"
                                    style={{ backgroundColor: `${feature.icon_color || primaryColor}20` }}
                                >
                                    <span className="text-3xl">{feature.icon || '📦'}</span>
                                </div>
                                <h3 className="text-2xl font-bold mb-3 text-gray-900">{feature.title || t('Feature')}</h3>
                                <p className="text-gray-600 leading-relaxed">
                                    {feature.description || ''}
                                </p>
                            </div>
                        ))}
                    </div>
                )}

                {/* Default Features if no custom features */}
                {showFeatures && (!features || features.length === 0) && (
                    <div className="mt-32 grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8">
                        <div className="bg-white p-8 rounded-2xl shadow-lg hover:shadow-2xl transform hover:-translate-y-2 transition-all duration-300 border border-gray-100">
                            <div
                                className="w-16 h-16 rounded-xl flex items-center justify-center mb-6"
                                style={{ backgroundColor: `${primaryColor}20` }}
                            >
                                <span className="text-3xl">📦</span>
                            </div>
                            <h3 className="text-2xl font-bold mb-3 text-gray-900">{t('Raw Materials Management')}</h3>
                            <p className="text-gray-600 leading-relaxed">
                                {t('Track and manage raw materials inventory with real-time alerts')}
                            </p>
                        </div>
                        <div className="bg-white p-8 rounded-2xl shadow-lg hover:shadow-2xl transform hover:-translate-y-2 transition-all duration-300 border border-gray-100">
                            <div
                                className="w-16 h-16 rounded-xl flex items-center justify-center mb-6"
                                style={{ backgroundColor: `${secondaryColor}20` }}
                            >
                                <span className="text-3xl">🏭</span>
                            </div>
                            <h3 className="text-2xl font-bold mb-3 text-gray-900">{t('Production Tracking')}</h3>
                            <p className="text-gray-600 leading-relaxed">
                                {t('Monitor production stages from assembly to packaging')}
                            </p>
                        </div>
                        <div className="bg-white p-8 rounded-2xl shadow-lg hover:shadow-2xl transform hover:-translate-y-2 transition-all duration-300 border border-gray-100">
                            <div
                                className="w-16 h-16 rounded-xl flex items-center justify-center mb-6"
                                style={{ backgroundColor: `${primaryColor}20` }}
                            >
                                <span className="text-3xl">📋</span>
                            </div>
                            <h3 className="text-2xl font-bold mb-3 text-gray-900">{t('Order Management')}</h3>
                            <p className="text-gray-600 leading-relaxed">
                                {t('Manage supplier orders and track delivery status')}
                            </p>
                        </div>
                        <div className="bg-white p-8 rounded-2xl shadow-lg hover:shadow-2xl transform hover:-translate-y-2 transition-all duration-300 border border-gray-100">
                            <div
                                className="w-16 h-16 rounded-xl flex items-center justify-center mb-6"
                                style={{ backgroundColor: `${secondaryColor}20` }}
                            >
                                <span className="text-3xl">📊</span>
                            </div>
                            <h3 className="text-2xl font-bold mb-3 text-gray-900">{t('Reports & Analytics')}</h3>
                            <p className="text-gray-600 leading-relaxed">
                                {t('Generate comprehensive reports and analytics')}
                            </p>
                        </div>
                    </div>
                )}

                {/* About Section */}
                {showAbout && aboutTitle && (
                    <div className="mt-32 bg-white rounded-3xl shadow-2xl p-12">
                        <div className="grid grid-cols-1 md:grid-cols-2 gap-12 items-center">
                            {aboutImage && (
                                <div>
                                    <img src={`/storage/${aboutImage}`} alt="About" className="rounded-2xl w-full" />
                                </div>
                            )}
                            <div>
                                <h2 className="text-4xl font-bold text-gray-900 mb-4">{aboutTitle}</h2>
                                <p className="text-xl text-gray-600 leading-relaxed">{aboutContent}</p>
                            </div>
                        </div>
                    </div>
                )}

                {/* Stats Section */}
                {showStats && stats.length > 0 && (
                    <div className="mt-32 bg-white rounded-3xl shadow-2xl p-12">
                        <div className="text-center mb-12">
                            <h2 className="text-4xl font-bold text-gray-900 mb-4">{t('Why Choose Us?')}</h2>
                            <p className="text-xl text-gray-600">{t('Everything you need to manage your factory efficiently')}</p>
                        </div>
                        <div className="grid grid-cols-1 md:grid-cols-3 gap-8">
                            {stats.map((stat, index) => (
                                <div key={index} className="text-center">
                                    <div
                                        className="text-5xl font-bold mb-2"
                                        style={{ color: stat.color || primaryColor }}
                                    >
                                        {stat.value || '100%'}
                                    </div>
                                    <div className="text-gray-600">{stat.label || t('Stat')}</div>
                                </div>
                            ))}
                        </div>
                    </div>
                )}

                {/* Default Stats if no custom stats */}
                {showStats && (!stats || stats.length === 0) && (
                    <div className="mt-32 bg-white rounded-3xl shadow-2xl p-12">
                        <div className="text-center mb-12">
                            <h2 className="text-4xl font-bold text-gray-900 mb-4">{t('Why Choose Us?')}</h2>
                            <p className="text-xl text-gray-600">{t('Everything you need to manage your factory efficiently')}</p>
                        </div>
                        <div className="grid grid-cols-1 md:grid-cols-3 gap-8">
                            <div className="text-center">
                                <div
                                    className="text-5xl font-bold mb-2"
                                    style={{ color: primaryColor }}
                                >
                                    100%
                                </div>
                                <div className="text-gray-600">{t('Automated')}</div>
                            </div>
                            <div className="text-center">
                                <div
                                    className="text-5xl font-bold mb-2"
                                    style={{ color: secondaryColor }}
                                >
                                    24/7
                                </div>
                                <div className="text-gray-600">{t('Support')}</div>
                            </div>
                            <div className="text-center">
                                <div
                                    className="text-5xl font-bold mb-2"
                                    style={{ color: primaryColor }}
                                >
                                    99.9%
                                </div>
                                <div className="text-gray-600">{t('Uptime')}</div>
                            </div>
                        </div>
                    </div>
                )}
            </div>

            {/* Footer */}
            <footer className="mt-32" style={{ backgroundColor: footerBgColor, color: footerTextColor }}>
                <div className="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
                    <div className="text-center">
                        {heroLogo && (
                            <img src={`/storage/${heroLogo}`} alt="Logo" className="h-16 w-auto mx-auto mb-4" />
                        )}
                        <h3 className="text-2xl font-bold mb-4">{factoryName}</h3>
                        <p className="mb-6 opacity-80">{footerText}</p>
                        <div className="flex justify-center space-x-6">
                            <Link href={homeUrl} className="opacity-70 hover:opacity-100 transition-opacity">
                                {t('Home')}
                            </Link>
                            {pages && pages.map((page) => (
                                <Link
                                    key={page.id}
                                    href={`/page/${page.slug}`}
                                    className="opacity-70 hover:opacity-100 transition-opacity"
                                >
                                    {page.title}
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
                            © {new Date().getFullYear()} {factoryName}. {t('All rights reserved')}.
                        </p>
                    </div>
                </div>
            </footer>
        </div>
    );
}

