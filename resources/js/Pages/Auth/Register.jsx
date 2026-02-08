import React from 'react';
import { Link, useForm, usePage } from '@inertiajs/react';
import { useTranslation } from '@/hooks/useTranslation';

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
        post('/register', {
            onError: (errors) => {
                console.log('Registration errors:', errors);
            },
            onSuccess: () => {
                console.log('Registration request submitted successfully');
            },
        });
    };

    return (
        <div className="min-h-screen flex items-center justify-center bg-gradient-to-br from-blue-50 via-indigo-50 to-purple-50 py-12 px-4 sm:px-6 lg:px-8" dir={isRTL ? 'rtl' : 'ltr'}>
            <div className="max-w-2xl w-full space-y-8">
                {/* Header with Logo */}
                <div className="text-center">
                    <div className="mx-auto w-20 h-20 bg-indigo-600 rounded-2xl flex items-center justify-center mb-4 shadow-lg">
                        <span className="text-4xl">🏭</span>
                    </div>
                    <h2 className="text-4xl font-extrabold text-gray-900 mb-2">
                        {t('Register')}
                    </h2>
                    <p className="text-lg text-gray-600">
                        {t('Create your factory account')}
                    </p>
                    <p className="mt-2 text-sm text-gray-500">
                        {t('Join us and start managing your factory')}
                    </p>
                </div>
                
                {/* Success Message */}
                {flash?.success && (
                    <div className="bg-green-50 border-2 border-green-200 rounded-xl p-4 mb-4">
                        <div className="flex items-center">
                            <svg className="w-5 h-5 text-green-600 mr-2" fill="currentColor" viewBox="0 0 20 20">
                                <path fillRule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clipRule="evenodd" />
                            </svg>
                            <p className="text-sm font-medium text-green-800">{flash.success}</p>
                        </div>
                    </div>
                )}

                {/* Error Message */}
                {flash?.error && (
                    <div className="bg-red-50 border-2 border-red-200 rounded-xl p-4 mb-4">
                        <div className="flex items-center">
                            <svg className="w-5 h-5 text-red-600 mr-2" fill="currentColor" viewBox="0 0 20 20">
                                <path fillRule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clipRule="evenodd" />
                            </svg>
                            <p className="text-sm font-medium text-red-800">{flash.error}</p>
                        </div>
                    </div>
                )}

                <form className="mt-8 space-y-6 bg-white p-8 rounded-2xl shadow-2xl" onSubmit={submit}>
                    {/* Registration Code Section - MUST BE FIRST */}
                    <div className="bg-yellow-50 border-2 border-yellow-200 rounded-xl p-4 mb-6">
                        <div className="flex items-start">
                            <svg className="w-6 h-6 text-yellow-600 mr-2 mt-0.5" fill="currentColor" viewBox="0 0 20 20">
                                <path fillRule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clipRule="evenodd" />
                            </svg>
                            <div>
                                <h3 className="text-lg font-semibold text-yellow-900 mb-2">
                                    {t('Registration Code Required')}
                                </h3>
                                <p className="text-sm text-yellow-700">
                                    {t('Please enter your registration code to proceed with factory registration')}
                                </p>
                            </div>
                        </div>
                    </div>

                    <div className="space-y-4">
                        {/* Registration Code - FIRST FIELD */}
                        <div className="border-2 border-yellow-300 rounded-xl p-4 bg-yellow-50">
                            <label htmlFor="registration_code" className="block text-sm font-bold text-gray-900 mb-2">
                                {t('Registration Code')} <span className="text-red-500 text-lg">*</span>
                            </label>
                            <input
                                id="registration_code"
                                name="registration_code"
                                type="text"
                                required
                                autoFocus
                                placeholder={t('Enter your registration code')}
                                className="mt-1 appearance-none relative block w-full px-4 py-3 border-2 border-yellow-400 bg-white placeholder-gray-400 text-gray-900 rounded-xl focus:outline-none focus:ring-2 focus:ring-yellow-500 focus:border-yellow-500 transition-all sm:text-sm uppercase font-bold text-lg"
                                value={data.registration_code}
                                onChange={(e) => setData('registration_code', e.target.value.toUpperCase())}
                            />
                            {errors.registration_code && (
                                <div className="mt-2 p-2 bg-red-50 border border-red-200 rounded-lg">
                                    <p className="text-sm text-red-600 font-medium">{errors.registration_code}</p>
                                </div>
                            )}
                            {!data.registration_code && (
                                <p className="mt-2 text-xs text-yellow-700">
                                    {t('This field is required. Please contact the administrator to get your registration code.')}
                                </p>
                            )}
                        </div>

                        {/* Factory Name */}
                        <div>
                            <label htmlFor="factory_name" className="block text-sm font-medium text-gray-700 mb-1">
                                {t('Factory Name')} <span className="text-red-500">*</span>
                            </label>
                            <input
                                id="factory_name"
                                name="factory_name"
                                type="text"
                                required
                                placeholder={t('Enter your factory name')}
                                className="mt-1 appearance-none relative block w-full px-4 py-3 border-2 border-gray-300 placeholder-gray-400 text-gray-900 rounded-xl focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition-all sm:text-sm"
                                value={data.factory_name}
                                onChange={(e) => setData('factory_name', e.target.value)}
                            />
                            {errors.factory_name && (
                                <p className="mt-1 text-sm text-red-600">{errors.factory_name}</p>
                            )}
                        </div>

                        {/* Manager Name */}
                        <div>
                            <label htmlFor="name" className="block text-sm font-medium text-gray-700 mb-1">
                                {t('Manager Name')} <span className="text-red-500">*</span>
                            </label>
                            <input
                                id="name"
                                name="name"
                                type="text"
                                required
                                className="mt-1 appearance-none relative block w-full px-4 py-3 border-2 border-gray-300 placeholder-gray-400 text-gray-900 rounded-xl focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition-all sm:text-sm"
                                value={data.name}
                                onChange={(e) => setData('name', e.target.value)}
                            />
                            {errors.name && (
                                <p className="mt-1 text-sm text-red-600">{errors.name}</p>
                            )}
                        </div>

                        {/* Email */}
                        <div>
                            <label htmlFor="email" className="block text-sm font-medium text-gray-700 mb-1">
                                {t('Email')} <span className="text-red-500">*</span>
                            </label>
                            <input
                                id="email"
                                name="email"
                                type="email"
                                autoComplete="email"
                                required
                                className="mt-1 appearance-none relative block w-full px-4 py-3 border-2 border-gray-300 placeholder-gray-400 text-gray-900 rounded-xl focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition-all sm:text-sm"
                                value={data.email}
                                onChange={(e) => setData('email', e.target.value)}
                            />
                            {errors.email && (
                                <p className="mt-1 text-sm text-red-600">{errors.email}</p>
                            )}
                        </div>

                        {/* Phone */}
                        <div>
                            <label htmlFor="phone" className="block text-sm font-medium text-gray-700 mb-1">
                                {t('Phone')} <span className="text-gray-400">({t('Optional')})</span>
                            </label>
                            <input
                                id="phone"
                                name="phone"
                                type="tel"
                                className="mt-1 appearance-none relative block w-full px-4 py-3 border-2 border-gray-300 placeholder-gray-400 text-gray-900 rounded-xl focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition-all sm:text-sm"
                                value={data.phone}
                                onChange={(e) => setData('phone', e.target.value)}
                            />
                            {errors.phone && (
                                <p className="mt-1 text-sm text-red-600">{errors.phone}</p>
                            )}
                        </div>

                        {/* Domain Section */}
                        <div className="border-t border-gray-200 pt-4">
                            <h3 className="text-md font-semibold text-gray-700 mb-3">
                                {t('Domain Settings')} <span className="text-gray-400 text-sm font-normal">({t('Optional')})</span>
                            </h3>
                            
                            <div className="grid grid-cols-1 md:grid-cols-2 gap-4">
                                {/* Domain */}
                                <div>
                                    <label htmlFor="domain" className="block text-sm font-medium text-gray-700 mb-1">
                                        {t('Full Domain')}
                                    </label>
                                    <input
                                        id="domain"
                                        name="domain"
                                        type="text"
                                        placeholder="factory.com"
                                        className="mt-1 appearance-none relative block w-full px-4 py-3 border-2 border-gray-300 placeholder-gray-400 text-gray-900 rounded-xl focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition-all sm:text-sm"
                                        value={data.domain}
                                        onChange={(e) => setData('domain', e.target.value)}
                                    />
                                    {errors.domain && (
                                        <p className="mt-1 text-sm text-red-600">{errors.domain}</p>
                                    )}
                                </div>

                                {/* Subdomain */}
                                <div>
                                    <label htmlFor="subdomain" className="block text-sm font-medium text-gray-700 mb-1">
                                        {t('Subdomain')}
                                    </label>
                                    <input
                                        id="subdomain"
                                        name="subdomain"
                                        type="text"
                                        placeholder="factory1"
                                        className="mt-1 appearance-none relative block w-full px-4 py-3 border-2 border-gray-300 placeholder-gray-400 text-gray-900 rounded-xl focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition-all sm:text-sm"
                                        value={data.subdomain}
                                        onChange={(e) => setData('subdomain', e.target.value)}
                                    />
                                    {errors.subdomain && (
                                        <p className="mt-1 text-sm text-red-600">{errors.subdomain}</p>
                                    )}
                                </div>
                            </div>
                        </div>

                        {/* Password */}
                        <div>
                            <label htmlFor="password" className="block text-sm font-medium text-gray-700 mb-1">
                                {t('Password')} <span className="text-red-500">*</span>
                            </label>
                            <input
                                id="password"
                                name="password"
                                type="password"
                                autoComplete="new-password"
                                required
                                className="mt-1 appearance-none relative block w-full px-4 py-3 border-2 border-gray-300 placeholder-gray-400 text-gray-900 rounded-xl focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition-all sm:text-sm"
                                value={data.password}
                                onChange={(e) => setData('password', e.target.value)}
                            />
                            {errors.password && (
                                <p className="mt-1 text-sm text-red-600">{errors.password}</p>
                            )}
                        </div>

                        {/* Confirm Password */}
                        <div>
                            <label htmlFor="password_confirmation" className="block text-sm font-medium text-gray-700 mb-1">
                                {t('Confirm Password')} <span className="text-red-500">*</span>
                            </label>
                            <input
                                id="password_confirmation"
                                name="password_confirmation"
                                type="password"
                                autoComplete="new-password"
                                required
                                className="mt-1 appearance-none relative block w-full px-4 py-3 border-2 border-gray-300 placeholder-gray-400 text-gray-900 rounded-xl focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition-all sm:text-sm"
                                value={data.password_confirmation}
                                onChange={(e) => setData('password_confirmation', e.target.value)}
                            />
                            {errors.password_confirmation && (
                                <p className="mt-1 text-sm text-red-600">{errors.password_confirmation}</p>
                            )}
                        </div>

                        {/* Notes */}
                        <div>
                            <label htmlFor="notes" className="block text-sm font-medium text-gray-700 mb-1">
                                {t('Additional Notes')} <span className="text-gray-400">({t('Optional')})</span>
                            </label>
                            <textarea
                                id="notes"
                                name="notes"
                                rows="3"
                                className="mt-1 appearance-none relative block w-full px-4 py-3 border-2 border-gray-300 placeholder-gray-400 text-gray-900 rounded-xl focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition-all sm:text-sm"
                                value={data.notes}
                                onChange={(e) => setData('notes', e.target.value)}
                            />
                            {errors.notes && (
                                <p className="mt-1 text-sm text-red-600">{errors.notes}</p>
                            )}
                        </div>
                    </div>

                    <div>
                        <button
                            type="submit"
                            disabled={processing}
                            className="group relative w-full flex justify-center py-3 px-4 border border-transparent text-base font-semibold rounded-xl text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 disabled:opacity-50 shadow-lg hover:shadow-xl transform hover:-translate-y-0.5 transition-all duration-200"
                        >
                            {processing ? (
                                <span className="flex items-center">
                                    <svg className="animate-spin -ml-1 mr-3 h-5 w-5 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                        <circle className="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" strokeWidth="4"></circle>
                                        <path className="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                                    </svg>
                                    {t('Processing...')}
                                </span>
                            ) : (
                                t('Submit Registration Request')
                            )}
                        </button>
                    </div>

                    <div className="bg-blue-50 border border-blue-200 rounded-xl p-4">
                        <p className="text-sm text-blue-800">
                            <strong>{t('Note:')}</strong> {t('Your registration request will be reviewed by the administration. You will receive an email notification once your request is approved.')}
                        </p>
                    </div>

                    <div className="text-center pt-4 border-t border-gray-200">
                        <p className="text-sm text-gray-600 mb-2">
                            {t('Already have an account?')}
                        </p>
                        <Link
                            href="/login"
                            className="text-sm font-semibold text-indigo-600 hover:text-indigo-700 transition-colors"
                        >
                            {t('Login Now')}
                        </Link>
                    </div>
                </form>
            </div>
        </div>
    );
}
