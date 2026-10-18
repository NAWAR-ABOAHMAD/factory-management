import React from 'react';
import { Link, usePage } from '@inertiajs/react';
import { useTranslation } from '@/hooks/useTranslation';

/* مسارات الصور في public/images/home/ */
const IMG = {
    screenshotDashboard: '/images/home/screenshot-dashboard.svg',
    screenshotMaterials: '/images/home/screenshot-materials.svg',
    screenshotProduction: '/images/home/screenshot-production.svg',
    factory1: '/images/home/factory-1.svg',
    factory2: '/images/home/factory-2.svg',
    factory3: '/images/home/factory-3.svg',
    factory4: '/images/home/factory-4.svg',
};

function Img({ src, alt, className = '' }) {
    const [err, setErr] = React.useState(false);
    if (err) {
        return (
            <div className={`flex items-center justify-center bg-stone-100 text-stone-400 text-xs font-medium ${className}`}>
                {alt}
            </div>
        );
    }
    return <img src={src} alt={alt} loading="lazy" onError={() => setErr(true)} className={`object-cover ${className}`} />;
}

export default function Home({ pages = [] }) {
    const { t, locale } = useTranslation();
    const { auth } = usePage().props;
    const isRTL = locale === 'ar';
    const [menuOpen, setMenuOpen] = React.useState(false);

    const switchLanguage = (newLocale) => {
        window.location.href = `/language/${newLocale}`;
    };

    const brandTitle = t('Factory Management System');
    const heroTitle = t('Welcome to Factory Management');
    const heroSubtitle = t('Manage your factory efficiently');
    const heroDescription = t(
        'Streamline your operations with our comprehensive factory management system. Track materials, monitor production, manage orders, and generate insights.'
    );
    const footerText = t('Your complete solution for factory operations');

    const features = [
        { icon: '📦', title: t('Raw Materials Management'), desc: t('Track and manage raw materials inventory with real-time alerts'), span: 'lg:col-span-2' },
        { icon: '🏭', title: t('Production Tracking'), desc: t('Monitor production stages from assembly to packaging'), span: '' },
        { icon: '📋', title: t('Order Management'), desc: t('Manage supplier orders and track delivery status'), span: '' },
        { icon: '📊', title: t('Reports & Analytics'), desc: t('Generate comprehensive reports and analytics'), span: 'lg:col-span-2' },
    ];

    const stats = [
        { v: '100%', l: t('Automated') },
        { v: '24/7', l: t('Support') },
        { v: '99.9%', l: t('Uptime') },
    ];

    const steps = [
        { num: '01', title: t('Step 1 title'), desc: t('Step 1 desc'), icon: '🚀' },
        { num: '02', title: t('Step 2 title'), desc: t('Step 2 desc'), icon: '⚙️' },
        { num: '03', title: t('Step 3 title'), desc: t('Step 3 desc'), icon: '📈' },
    ];

    const screenshots = [
        { src: IMG.screenshotDashboard, label: t('Screenshot: Dashboard overview') },
        { src: IMG.screenshotMaterials, label: t('Screenshot: Raw materials') },
        { src: IMG.screenshotProduction, label: t('Screenshot: Production tracking') },
    ];

    return (
        <div className="min-h-screen bg-[#f7f5f2] text-stone-900 antialiased selection:bg-emerald-200/60" dir={isRTL ? 'rtl' : 'ltr'}>
            {/* خلفية */}
            <div className="pointer-events-none fixed inset-0 -z-10 overflow-hidden">
                <div className="absolute -top-48 left-1/2 h-[520px] w-[120%] max-w-none -translate-x-1/2 bg-[radial-gradient(ellipse_at_top,rgba(16,185,129,0.18),transparent_55%)]" />
                <div className="absolute top-40 -right-40 h-96 w-96 rounded-full bg-amber-200/25 blur-3xl" />
                <div className="absolute bottom-0 left-0 h-80 w-80 rounded-full bg-teal-200/20 blur-3xl" />
                <div
                    className="absolute inset-0 opacity-[0.35]"
                    style={{
                        backgroundImage: `url("data:image/svg+xml,%3Csvg width='60' height='60' viewBox='0 0 60 60' xmlns='http://www.w3.org/2000/svg'%3E%3Cg fill='none' fill-rule='evenodd'%3E%3Cg fill='%2378716c' fill-opacity='0.06'%3E%3Cpath d='M36 34v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6 34v-4H4v4H0v2h4v4h2v-4h4v-2H6zM6 4V0H4v4H0v2h4v4h2V6h4V4H6z'/%3E%3C/g%3E%3C/g%3E%3C/svg%3E")`,
                    }}
                />
            </div>

            {/* ════════════ شريط علوي ════════════ */}
            <header className="relative z-50 border-b border-stone-200/80 bg-white/70 backdrop-blur-xl">
                <div className="mx-auto flex max-w-7xl items-center justify-between gap-4 px-4 py-4 sm:px-6 lg:px-8">
                    <div className="flex min-w-0 items-center gap-3">
                        <span className="flex h-10 w-10 shrink-0 items-center justify-center rounded-2xl bg-linear-to-br from-emerald-600 to-teal-700 text-lg shadow-lg shadow-emerald-900/10">
                            🏭
                        </span>
                        <span className="truncate text-lg font-bold tracking-tight text-stone-900">{brandTitle}</span>
                    </div>
                    <nav className="hidden items-center gap-1 md:flex">
                        {pages.map((page) => (
                            <Link key={page.id} href={`/page/${page.slug}`} className="rounded-full px-4 py-2 text-sm font-medium text-stone-600 transition hover:bg-stone-100 hover:text-stone-900">
                                {page.title}
                            </Link>
                        ))}
                    </nav>
                    <div className="flex shrink-0 items-center gap-2">
                        <button type="button" className="rounded-full border border-stone-200 px-3 py-2 text-sm font-semibold md:hidden" onClick={() => setMenuOpen((o) => !o)} aria-expanded={menuOpen}>
                            {t('Menu')}
                        </button>
                        <div className="flex rounded-full border border-stone-200 bg-white p-0.5 shadow-sm">
                            <button type="button" onClick={() => switchLanguage('ar')} className={`rounded-full px-3 py-1.5 text-xs font-semibold transition ${locale === 'ar' ? 'bg-stone-900 text-white shadow' : 'text-stone-500 hover:text-stone-800'}`}>عربي</button>
                            <button type="button" onClick={() => switchLanguage('en')} className={`rounded-full px-3 py-1.5 text-xs font-semibold transition ${locale === 'en' ? 'bg-stone-900 text-white shadow' : 'text-stone-500 hover:text-stone-800'}`}>EN</button>
                        </div>
                        {auth?.user ? (
                            <Link href="/dashboard" className="rounded-full bg-emerald-600 px-5 py-2.5 text-sm font-semibold text-white shadow-md shadow-emerald-900/15 transition hover:bg-emerald-700">{t('Dashboard')}</Link>
                        ) : (
                            <>
                                <Link href="/login" className="hidden rounded-full px-4 py-2 text-sm font-semibold text-stone-600 hover:text-stone-900 sm:inline">{t('Login')}</Link>
                                <Link href="/register" className="rounded-full bg-stone-900 px-5 py-2.5 text-sm font-semibold text-white shadow-md transition hover:bg-stone-800">{t('Register')}</Link>
                            </>
                        )}
                    </div>
                </div>
                {menuOpen && (
                    <div className="border-t border-stone-200 px-4 py-3 md:hidden">
                        {pages.map((page) => (
                            <Link key={page.id} href={`/page/${page.slug}`} className="block rounded-lg px-3 py-2 text-sm font-medium text-stone-700" onClick={() => setMenuOpen(false)}>
                                {page.title}
                            </Link>
                        ))}
                        {!auth?.user && (
                            <Link href="/login" className="block rounded-lg px-3 py-2 text-sm font-medium text-stone-700">{t('Login')}</Link>
                        )}
                    </div>
                )}
            </header>

            {/* ════════════ هيرو ════════════ */}
            <section className="relative px-4 pb-16 pt-12 sm:px-6 sm:pb-24 sm:pt-16 lg:px-8">
                <div className="mx-auto grid max-w-7xl items-center gap-14 lg:grid-cols-2 lg:gap-12">
                    <div className="order-2 lg:order-1">
                        <p className="mb-4 inline-flex items-center gap-2 rounded-full border border-emerald-200/80 bg-emerald-50/90 px-4 py-1.5 text-xs font-bold uppercase tracking-widest text-emerald-800">
                            <span className="h-1.5 w-1.5 rounded-full bg-emerald-500" aria-hidden />
                            {heroSubtitle}
                        </p>
                        <h1 className="text-4xl font-extrabold leading-[1.08] tracking-tight text-stone-900 sm:text-5xl lg:text-6xl">{heroTitle}</h1>
                        <p className="mt-6 max-w-xl text-lg leading-relaxed text-stone-600">{heroDescription}</p>
                        <div className="mt-10 flex flex-wrap items-center gap-4">
                            {!auth?.user && (
                                <>
                                    <Link href="/register" className="inline-flex min-h-[52px] min-w-[160px] items-center justify-center rounded-2xl bg-linear-to-r from-emerald-600 to-teal-600 px-8 text-base font-bold text-white shadow-xl shadow-emerald-900/20 transition hover:brightness-105">
                                        {t('Get Started')}
                                    </Link>
                                    <Link href="/login" className="inline-flex min-h-[52px] min-w-[140px] items-center justify-center rounded-2xl border-2 border-stone-300 bg-white px-8 text-base font-bold text-stone-800 shadow-sm transition hover:border-stone-400">
                                        {t('Login')}
                                    </Link>
                                </>
                            )}
                            {auth?.user && (
                                <Link href="/dashboard" className="inline-flex min-h-[52px] items-center justify-center rounded-2xl bg-linear-to-r from-emerald-600 to-teal-600 px-10 text-base font-bold text-white shadow-xl shadow-emerald-900/20">
                                    {t('Go to Dashboard')}
                                </Link>
                            )}
                        </div>
                    </div>
                    <div className="order-1 lg:order-2">
                        <div className="relative mx-auto max-w-lg">
                            <div className="absolute -inset-4 rounded-4xl bg-linear-to-br from-emerald-400/20 via-teal-400/10 to-amber-300/20 blur-2xl" />
                            <div className="relative overflow-hidden rounded-[1.75rem] border border-stone-200/90 bg-white shadow-2xl shadow-stone-900/10 ring-1 ring-stone-100">
                                <div className="flex items-center gap-2 border-b border-stone-100 bg-stone-50/80 px-4 py-3">
                                    <div className="flex gap-1.5">
                                        <span className="h-3 w-3 rounded-full bg-red-400/90" />
                                        <span className="h-3 w-3 rounded-full bg-amber-400/90" />
                                        <span className="h-3 w-3 rounded-full bg-emerald-400/90" />
                                    </div>
                                    <span className="ml-2 flex-1 truncate text-center text-xs font-medium text-stone-400">{brandTitle}</span>
                                </div>
                                <div className="space-y-4 p-5">
                                    <div className="flex gap-3">
                                        <div className="h-24 flex-1 rounded-xl bg-linear-to-br from-emerald-50 to-teal-50 p-3 ring-1 ring-emerald-100">
                                            <p className="text-[10px] font-bold uppercase text-emerald-700">{t('Raw Materials')}</p>
                                            <p className="mt-2 text-2xl font-black tabular-nums text-stone-900">1,240</p>
                                            <div className="mt-2 h-1.5 overflow-hidden rounded-full bg-emerald-100">
                                                <div className="h-full w-4/5 rounded-full bg-emerald-500" />
                                            </div>
                                        </div>
                                        <div className="h-24 flex-1 rounded-xl bg-linear-to-br from-amber-50 to-orange-50 p-3 ring-1 ring-amber-100">
                                            <p className="text-[10px] font-bold uppercase text-amber-800">{t('Production')}</p>
                                            <p className="mt-2 text-2xl font-black tabular-nums text-stone-900">98%</p>
                                            <div className="mt-2 flex h-8 items-end gap-1">
                                                {[10, 22, 16, 28, 18].map((h, i) => (
                                                    <div key={i} className="flex-1 rounded-sm bg-amber-400/90" style={{ height: `${h}px` }} />
                                                ))}
                                            </div>
                                        </div>
                                    </div>
                                    <div className="rounded-xl border border-dashed border-stone-200 bg-stone-50/50 p-4">
                                        <div className="mb-2 flex items-center justify-between text-xs font-semibold text-stone-500">
                                            <span>{t('Orders')}</span>
                                            <span className="text-emerald-600">+12%</span>
                                        </div>
                                        <div className="h-2 overflow-hidden rounded-full bg-stone-200">
                                            <div className="h-full w-2/3 rounded-full bg-linear-to-r from-emerald-500 to-teal-500" />
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </section>

            {/* ════════════ شريط ثقة ════════════ */}
            <section className="border-y border-stone-200 bg-white/60 py-10 backdrop-blur-sm">
                <div className="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                    <p className="mb-6 text-center text-sm font-semibold uppercase tracking-widest text-stone-500">{t('Platform you can trust')}</p>
                    <div className="flex flex-wrap items-center justify-center gap-10 sm:gap-16 lg:gap-24">
                        {stats.map((s, i) => (
                            <div key={i} className="text-center">
                                <p className="text-4xl font-black tabular-nums tracking-tight text-emerald-700 sm:text-5xl">{s.v}</p>
                                <p className="mt-1 text-sm font-semibold uppercase tracking-wider text-stone-500">{s.l}</p>
                            </div>
                        ))}
                    </div>
                </div>
            </section>

            {/* ════════════ لقطات شاشة ════════════ */}
            <section className="px-4 py-20 sm:px-6 sm:py-28 lg:px-8">
                <div className="mx-auto max-w-7xl">
                    <div className="mb-14 text-center">
                        <h2 className="text-3xl font-extrabold tracking-tight text-stone-900 sm:text-4xl">{t('See the system in action')}</h2>
                        <p className="mx-auto mt-4 max-w-2xl text-lg text-stone-600">{t('See the system in action desc')}</p>
                    </div>
                    <div className="grid gap-6 lg:grid-cols-3">
                        {screenshots.map((shot, i) => (
                            <div key={i} className={`group overflow-hidden rounded-3xl border border-stone-200/90 bg-white shadow-sm transition hover:-translate-y-1 hover:shadow-xl ${i === 0 ? 'lg:col-span-2 lg:row-span-2' : ''}`}>
                                <Img
                                    src={shot.src}
                                    alt={shot.label}
                                    className={`w-full ${i === 0 ? 'h-64 sm:h-80 lg:h-full' : 'h-48 sm:h-56'}`}
                                />
                                <div className="border-t border-stone-100 px-6 py-4">
                                    <p className="text-sm font-semibold text-stone-700">{shot.label}</p>
                                </div>
                            </div>
                        ))}
                    </div>
                </div>
            </section>

            {/* ════════════ مميزات ════════════ */}
            <section className="px-4 pb-20 sm:px-6 lg:px-8">
                <div className="mx-auto max-w-7xl">
                    <div className="mb-14 text-center">
                        <h2 className="text-3xl font-extrabold tracking-tight text-stone-900 sm:text-4xl">{t('Why Choose Us?')}</h2>
                        <p className="mx-auto mt-4 max-w-2xl text-lg text-stone-600">{t('Everything you need to manage your factory efficiently')}</p>
                    </div>
                    <div className="grid grid-cols-1 gap-5 lg:grid-cols-3">
                        {features.map((f, i) => (
                            <div key={i} className={`rounded-3xl border border-stone-200/90 bg-white p-8 shadow-sm transition duration-300 hover:-translate-y-1 hover:bg-emerald-50/30 hover:shadow-xl hover:shadow-stone-900/5 ${f.span}`}>
                                <span className="mb-4 inline-flex h-14 w-14 items-center justify-center rounded-2xl bg-linear-to-br from-stone-100 to-stone-50 text-2xl shadow-inner ring-1 ring-stone-200/80">
                                    {f.icon}
                                </span>
                                <h3 className="text-xl font-bold text-stone-900">{f.title}</h3>
                                <p className="mt-2 leading-relaxed text-stone-600">{f.desc}</p>
                            </div>
                        ))}
                    </div>
                </div>
            </section>

            {/* ════════════ كيف يعمل ════════════ */}
            <section className="bg-white/60 px-4 py-20 backdrop-blur-sm sm:px-6 sm:py-28 lg:px-8">
                <div className="mx-auto max-w-7xl">
                    <div className="mb-14 text-center">
                        <h2 className="text-3xl font-extrabold tracking-tight text-stone-900 sm:text-4xl">{t('How it works')}</h2>
                        <p className="mx-auto mt-4 max-w-2xl text-lg text-stone-600">{t('How it works desc')}</p>
                    </div>
                    <div className="relative grid gap-8 md:grid-cols-3">
                        <div className="pointer-events-none absolute top-14 hidden h-0.5 w-full bg-linear-to-r from-emerald-200 via-teal-200 to-emerald-100 md:block" />
                        {steps.map((step, i) => (
                            <div key={i} className="relative text-center">
                                <div className="relative z-10 mx-auto mb-6 flex h-20 w-20 items-center justify-center rounded-3xl border border-stone-200 bg-white text-3xl shadow-lg ring-4 ring-[#f7f5f2]">
                                    {step.icon}
                                </div>
                                <span className="mb-2 inline-block rounded-full bg-emerald-100 px-3 py-1 text-xs font-black tracking-widest text-emerald-700">{step.num}</span>
                                <h3 className="text-xl font-bold text-stone-900">{step.title}</h3>
                                <p className="mx-auto mt-2 max-w-xs text-stone-600">{step.desc}</p>
                            </div>
                        ))}
                    </div>
                </div>
            </section>

            {/* ════════════ معرض مصانع ════════════ */}
            <section className="px-4 py-20 sm:px-6 sm:py-28 lg:px-8">
                <div className="mx-auto max-w-7xl">
                    <div className="mb-14 text-center">
                        <h2 className="text-3xl font-extrabold tracking-tight text-stone-900 sm:text-4xl">{t('Factories & production')}</h2>
                        <p className="mx-auto mt-4 max-w-2xl text-lg text-stone-600">{t('Factories & production desc')}</p>
                    </div>
                    <div className="grid grid-cols-2 gap-4 sm:gap-6 lg:grid-cols-4">
                        {[IMG.factory1, IMG.factory2, IMG.factory3, IMG.factory4].map((src, i) => (
                            <div key={i} className={`group overflow-hidden rounded-3xl border border-stone-200/80 shadow-sm transition hover:shadow-xl ${i === 0 ? 'col-span-2 row-span-2' : ''}`}>
                                <Img
                                    src={src}
                                    alt={`${t('Factories & production')} ${i + 1}`}
                                    className={`w-full transition duration-500 group-hover:scale-105 ${i === 0 ? 'h-64 sm:h-80 lg:h-full' : 'h-36 sm:h-48'}`}
                                />
                            </div>
                        ))}
                    </div>
                </div>
            </section>

            {/* ════════════ دعوة لإجراء ════════════ */}
            <section className="px-4 py-10 sm:px-6 lg:px-8">
                <div className="mx-auto max-w-5xl overflow-hidden rounded-4xl bg-linear-to-br from-emerald-700 via-teal-800 to-stone-900 p-10 text-center shadow-2xl shadow-emerald-900/25 sm:p-14">
                    <h2 className="text-3xl font-extrabold text-white sm:text-4xl">{t('Ready to transform your factory?')}</h2>
                    <p className="mx-auto mt-4 max-w-lg text-emerald-100/95">{t('Ready CTA desc')}</p>
                    {!auth?.user && (
                        <div className="mt-8 flex flex-wrap justify-center gap-4">
                            <Link href="/register" className="inline-flex rounded-2xl bg-white px-8 py-4 text-base font-bold text-teal-900 shadow-lg transition hover:bg-emerald-50">
                                {t('Start free trial')}
                            </Link>
                            <Link href="/login" className="inline-flex rounded-2xl border-2 border-white/40 px-8 py-4 text-base font-bold text-white hover:bg-white/10">
                                {t('Login')}
                            </Link>
                        </div>
                    )}
                    {auth?.user && (
                        <div className="mt-8">
                            <Link href="/dashboard" className="inline-flex rounded-2xl bg-white px-8 py-4 text-base font-bold text-teal-900 shadow-lg transition hover:bg-emerald-50">
                                {t('Go to Dashboard')}
                            </Link>
                        </div>
                    )}
                </div>
            </section>

            {/* ════════════ تذييل ════════════ */}
            <footer className="mt-10 border-t border-stone-200 bg-stone-900 text-stone-400">
                <div className="mx-auto max-w-7xl px-4 py-14 sm:px-6 lg:px-8">
                    <div className="flex flex-col items-center justify-between gap-8 sm:flex-row sm:items-start">
                        <div className="text-center sm:text-start">
                            <p className="text-lg font-bold text-white">{brandTitle}</p>
                            <p className="mt-2 max-w-sm text-sm leading-relaxed">{footerText}</p>
                        </div>
                        <div className="flex flex-wrap justify-center gap-x-8 gap-y-2 text-sm">
                            <Link href="/" className="hover:text-white">{t('Home')}</Link>
                            {pages.map((page) => (
                                <Link key={page.id} href={`/page/${page.slug}`} className="hover:text-white">{page.title}</Link>
                            ))}
                            <Link href="/login" className="hover:text-white">{t('Login')}</Link>
                            <Link href="/register" className="hover:text-white">{t('Register')}</Link>
                        </div>
                    </div>
                    <p className="mt-10 text-center text-xs text-stone-600">
                        © {new Date().getFullYear()} {brandTitle}. {t('All rights reserved')}.
                    </p>
                </div>
            </footer>
        </div>
    );
}
