import React from 'react';
import { Link, useForm, usePage } from '@inertiajs/react';
import { useTranslation } from '@/hooks/useTranslation';
import AuthLayout, { PRIMARY, SECONDARY } from '@/Components/Auth/AuthLayout';

const inputClass =
    'mt-1.5 block w-full px-4 py-3 rounded-xl border border-gray-200 bg-white text-gray-900 placeholder-gray-400 shadow-sm transition focus:outline-none focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500';

const labelClass = 'block text-sm font-medium text-gray-700 mb-1';

export default function Register() {
    const { t, locale } = useTranslation();
    const { flash } = usePage().props;
    const isRTL = locale === 'ar';
    const { data, setData, post, processing, errors } = useForm({
        name: '',
        email: '',
        password: '',
        password_confirmation: '',
        registration_code: '',
        factory_name: '',
        phone: '',
        domain: '',
        subdomain: '',
        notes: '',
    });

    const submit = (e) => {
        e.preventDefault();
        post('/register');
    };

    return (
        <AuthLayout
            title={t('Register')}
            subtitle={t('Join us and start managing your factory')}
            maxWidth="xl"
        >
            <form className="space-y-6" onSubmit={submit} dir={isRTL ? 'rtl' : 'ltr'}>
                {flash?.success && (
                    <div
                        className="rounded-xl border px-4 py-3 flex items-start gap-3"
                        style={{ backgroundColor: '#ecfdf5', borderColor: '#a7f3d0' }}
                    >
                        <svg className="w-5 h-5 text-emerald-600 shrink-0 mt-0.5" fill="currentColor" viewBox="0 0 20 20" aria-hidden>
                            <path
                                fillRule="evenodd"
                                d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z"
                                clipRule="evenodd"
                            />
                        </svg>
                        <p className="text-sm font-medium text-emerald-900">{flash.success}</p>
                    </div>
                )}

                {flash?.error && (
                    <div
                        className="rounded-xl border px-4 py-3 flex items-start gap-3"
                        style={{ backgroundColor: '#fef2f2', borderColor: '#fecaca' }}
                    >
                        <svg className="w-5 h-5 text-red-600 shrink-0 mt-0.5" fill="currentColor" viewBox="0 0 20 20" aria-hidden>
                            <path
                                fillRule="evenodd"
                                d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z"
                                clipRule="evenodd"
                            />
                        </svg>
                        <p className="text-sm font-medium text-red-800">{flash.error}</p>
                    </div>
                )}

                {/* Registration code — visually distinct, aligned with system accent */}
                <div
                    className="rounded-2xl border p-4 sm:p-5"
                    style={{
                        borderColor: `${PRIMARY}35`,
                        background: `linear-gradient(135deg, ${PRIMARY}08, ${SECONDARY}0a)`,
                    }}
                >
                    <div className="flex gap-3 items-start">
                        <div
                            className="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl text-lg shadow-sm"
                            style={{ background: `linear-gradient(135deg, ${PRIMARY}, ${SECONDARY})` }}
                            aria-hidden
                        >
                            🔑
                        </div>
                        <div className="min-w-0 flex-1">
                            <h3 className="text-base font-bold text-gray-900">{t('Registration Code Required')}</h3>
                            <p className="mt-1 text-sm text-gray-600 leading-relaxed">
                                {t('Please enter your registration code to proceed with factory registration')}
                            </p>
                        </div>
                    </div>
                    <div className="mt-4">
                        <label htmlFor="registration_code" className={labelClass}>
                            {t('Registration Code')} <span className="text-red-500">*</span>
                        </label>
                        <input
                            id="registration_code"
                            name="registration_code"
                            type="text"
                            required
                            autoFocus
                            placeholder={t('Enter your registration code')}
                            className={`${inputClass} uppercase tracking-wider font-semibold text-base`}
                            style={{ borderColor: `${PRIMARY}55` }}
                            value={data.registration_code}
                            onChange={(e) => setData('registration_code', e.target.value.toUpperCase())}
                        />
                        {errors.registration_code && (
                            <p className="mt-1.5 text-sm text-red-600 font-medium">{errors.registration_code}</p>
                        )}
                        {!data.registration_code && (
                            <p className="mt-2 text-xs text-gray-500">{t('This field is required. Please contact the administrator to get your registration code.')}</p>
                        )}
                    </div>
                </div>

                <div className="space-y-5">
                    <div>
                        <label htmlFor="factory_name" className={labelClass}>
                            {t('Factory Name')} <span className="text-red-500">*</span>
                        </label>
                        <input
                            id="factory_name"
                            name="factory_name"
                            type="text"
                            required
                            placeholder={t('Enter your factory name')}
                            className={inputClass}
                            value={data.factory_name}
                            onChange={(e) => setData('factory_name', e.target.value)}
                        />
                        {errors.factory_name && <p className="mt-1.5 text-sm text-red-600">{errors.factory_name}</p>}
                    </div>

                    <div>
                        <label htmlFor="name" className={labelClass}>
                            {t('Manager Name')} <span className="text-red-500">*</span>
                        </label>
                        <input
                            id="name"
                            name="name"
                            type="text"
                            required
                            className={inputClass}
                            value={data.name}
                            onChange={(e) => setData('name', e.target.value)}
                        />
                        {errors.name && <p className="mt-1.5 text-sm text-red-600">{errors.name}</p>}
                    </div>

                    <div>
                        <label htmlFor="email" className={labelClass}>
                            {t('Email')} <span className="text-red-500">*</span>
                        </label>
                        <input
                            id="email"
                            name="email"
                            type="email"
                            autoComplete="email"
                            required
                            className={inputClass}
                            value={data.email}
                            onChange={(e) => setData('email', e.target.value)}
                        />
                        {errors.email && <p className="mt-1.5 text-sm text-red-600">{errors.email}</p>}
                    </div>

                    <div>
                        <label htmlFor="phone" className={labelClass}>
                            {t('Phone')} <span className="text-gray-400 text-xs font-normal">({t('Optional')})</span>
                        </label>
                        <input
                            id="phone"
                            name="phone"
                            type="tel"
                            className={inputClass}
                            value={data.phone}
                            onChange={(e) => setData('phone', e.target.value)}
                        />
                        {errors.phone && <p className="mt-1.5 text-sm text-red-600">{errors.phone}</p>}
                    </div>

                    <div className="pt-2 border-t border-gray-100">
                        <h3 className="text-sm font-semibold text-gray-900 mb-3 flex items-center gap-2">
                            <span className="w-1 h-5 rounded-full bg-indigo-600" aria-hidden />
                            {t('Domain Settings')}{' '}
                            <span className="text-gray-400 font-normal text-xs">({t('Optional')})</span>
                        </h3>
                        <div className="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <label htmlFor="domain" className={labelClass}>
                                    {t('Full Domain')}
                                </label>
                                <input
                                    id="domain"
                                    name="domain"
                                    type="text"
                                    placeholder={t('factory.com')}
                                    className={inputClass}
                                    value={data.domain}
                                    onChange={(e) => setData('domain', e.target.value)}
                                />
                                {errors.domain && <p className="mt-1.5 text-sm text-red-600">{errors.domain}</p>}
                            </div>
                            <div>
                                <label htmlFor="subdomain" className={labelClass}>
                                    {t('Subdomain')}
                                </label>
                                <input
                                    id="subdomain"
                                    name="subdomain"
                                    type="text"
                                    placeholder={t('factory1')}
                                    className={inputClass}
                                    value={data.subdomain}
                                    onChange={(e) => setData('subdomain', e.target.value)}
                                />
                                {errors.subdomain && <p className="mt-1.5 text-sm text-red-600">{errors.subdomain}</p>}
                            </div>
                        </div>
                    </div>

                    <div>
                        <label htmlFor="password" className={labelClass}>
                            {t('Password')} <span className="text-red-500">*</span>
                        </label>
                        <input
                            id="password"
                            name="password"
                            type="password"
                            autoComplete="new-password"
                            required
                            className={inputClass}
                            value={data.password}
                            onChange={(e) => setData('password', e.target.value)}
                        />
                        {errors.password && <p className="mt-1.5 text-sm text-red-600">{errors.password}</p>}
                    </div>

                    <div>
                        <label htmlFor="password_confirmation" className={labelClass}>
                            {t('Confirm Password')} <span className="text-red-500">*</span>
                        </label>
                        <input
                            id="password_confirmation"
                            name="password_confirmation"
                            type="password"
                            autoComplete="new-password"
                            required
                            className={inputClass}
                            value={data.password_confirmation}
                            onChange={(e) => setData('password_confirmation', e.target.value)}
                        />
                        {errors.password_confirmation && (
                            <p className="mt-1.5 text-sm text-red-600">{errors.password_confirmation}</p>
                        )}
                    </div>

                    <div>
                        <label htmlFor="notes" className={labelClass}>
                            {t('Additional Notes')}{' '}
                            <span className="text-gray-400 text-xs font-normal">({t('Optional')})</span>
                        </label>
                        <textarea
                            id="notes"
                            name="notes"
                            rows={3}
                            className={inputClass}
                            value={data.notes}
                            onChange={(e) => setData('notes', e.target.value)}
                        />
                        {errors.notes && <p className="mt-1.5 text-sm text-red-600">{errors.notes}</p>}
                    </div>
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
                            <svg className="animate-spin h-5 w-5 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" aria-hidden>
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
                        t('Submit Registration Request')
                    )}
                </button>

                <div
                    className="rounded-xl border px-4 py-3 text-sm"
                    style={{ backgroundColor: '#eff6ff', borderColor: '#bfdbfe', color: '#1e3a8a' }}
                >
                    <strong className="font-semibold">{t('Note:')}</strong>{' '}
                    {t('Your registration request will be reviewed by the administration. You will receive an email notification once your request is approved.')}
                </div>

                <div className="text-center pt-2 border-t border-gray-100">
                    <p className="text-sm text-gray-600 mb-2">{t('Already have an account?')}</p>
                    <Link href="/login" className="text-sm font-semibold text-indigo-600 hover:text-indigo-800 transition-colors">
                        {t('Login Now')}
                    </Link>
                </div>
            </form>
        </AuthLayout>
    );
}
