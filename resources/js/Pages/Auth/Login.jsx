import React from 'react';
import { Link, useForm } from '@inertiajs/react';
import { useTranslation } from '@/hooks/useTranslation';
import AuthLayout, { PRIMARY } from '@/Components/Auth/AuthLayout';

const inputClass =
    'mt-1.5 block w-full px-4 py-3 rounded-xl border border-gray-200 bg-white text-gray-900 placeholder-gray-400 shadow-sm transition focus:outline-none focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500';

export default function Login({ status }) {
    const { t, locale } = useTranslation();
    const isRTL = locale === 'ar';
    const { data, setData, post, processing, errors } = useForm({
        email: '',
        password: '',
        remember: false,
    });

    const submit = (e) => {
        e.preventDefault();
        post('/login');
    };

    return (
        <AuthLayout
            title={t('Login')}
            subtitle={t('Welcome back! Please login to your account')}
            maxWidth="md"
        >
            <form className="space-y-6" onSubmit={submit} dir={isRTL ? 'rtl' : 'ltr'}>
                {status && (
                    <div
                        className="rounded-xl border px-4 py-3 text-sm font-medium"
                        style={{
                            backgroundColor: '#ecfdf5',
                            borderColor: '#a7f3d0',
                            color: '#065f46',
                        }}
                    >
                        {status}
                    </div>
                )}

                <div className="space-y-5">
                    <div>
                        <label htmlFor="email" className="block text-sm font-medium text-gray-700 mb-1">
                            {t('Email')}
                        </label>
                        <input
                            id="email"
                            name="email"
                            type="email"
                            autoComplete="email"
                            required
                            className={inputClass}
                            placeholder={t('Email')}
                            value={data.email}
                            onChange={(e) => setData('email', e.target.value)}
                        />
                        {errors.email && <p className="mt-1.5 text-sm text-red-600">{errors.email}</p>}
                    </div>

                    <div>
                        <label htmlFor="password" className="block text-sm font-medium text-gray-700 mb-1">
                            {t('Password')}
                        </label>
                        <input
                            id="password"
                            name="password"
                            type="password"
                            autoComplete="current-password"
                            required
                            className={inputClass}
                            placeholder={t('Password')}
                            value={data.password}
                            onChange={(e) => setData('password', e.target.value)}
                        />
                        {errors.password && <p className="mt-1.5 text-sm text-red-600">{errors.password}</p>}
                    </div>
                </div>

                <div className="flex items-center">
                    <input
                        id="remember"
                        name="remember"
                        type="checkbox"
                        className="h-4 w-4 rounded border-gray-300 text-indigo-600 focus:ring-indigo-500"
                        style={{ accentColor: PRIMARY }}
                        checked={data.remember}
                        onChange={(e) => setData('remember', e.target.checked)}
                    />
                    <label htmlFor="remember" className={`${isRTL ? 'mr-2' : 'ml-2'} block text-sm text-gray-700`}>
                        {t('Remember Me')}
                    </label>
                </div>

                <button
                    type="submit"
                    disabled={processing}
                    className="w-full flex justify-center items-center gap-2 py-3.5 px-4 rounded-xl font-semibold text-white shadow-lg transition-all duration-200 disabled:opacity-50 hover:brightness-105 active:scale-[0.99]"
                    style={{
                        background: `linear-gradient(135deg, ${PRIMARY}, #4338ca)`,
                        boxShadow: '0 10px 25px -5px rgba(79, 70, 229, 0.35)',
                    }}
                >
                    {processing ? (
                        <>
                            <svg
                                className="animate-spin h-5 w-5 text-white"
                                xmlns="http://www.w3.org/2000/svg"
                                fill="none"
                                viewBox="0 0 24 24"
                                aria-hidden
                            >
                                <circle className="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" strokeWidth="4" />
                                <path
                                    className="opacity-75"
                                    fill="currentColor"
                                    d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"
                                />
                            </svg>
                            {t('Processing...')}
                        </>
                    ) : (
                        t('Login')
                    )}
                </button>

                <div className="text-center pt-2 border-t border-gray-100">
                    <p className="text-sm text-gray-600 mb-2">{t("Don't have an account?")}</p>
                    <Link
                        href="/register"
                        className="text-sm font-semibold text-indigo-600 hover:text-indigo-800 transition-colors"
                    >
                        {t('Register Now')}
                    </Link>
                </div>
            </form>
        </AuthLayout>
    );
}
