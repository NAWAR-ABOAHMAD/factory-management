import React from 'react';
import { Link, useForm } from '@inertiajs/react';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout';
import { useTranslation } from '@/hooks/useTranslation';

export default function Edit({ rawMaterial }) {
    const { t } = useTranslation();
    const { data, setData, put, processing, errors } = useForm({
        name: rawMaterial.name || '',
        quantity_available: rawMaterial.quantity_available || '',
        unit: rawMaterial.unit || '',
        min_quantity: rawMaterial.min_quantity || '',
    });

    const submit = (e) => {
        e.preventDefault();
        put(`/raw-materials/${rawMaterial.id}`);
    };

    return (
        <AuthenticatedLayout>
            <div className="py-12">
                <div className="max-w-7xl mx-auto sm:px-6 lg:px-8">
                    <div className="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                        <div className="p-6">
                            <div className="flex justify-between items-center mb-4">
                                <h2 className="text-2xl font-bold">{t('Edit')} {t('Raw Materials')}</h2>
                                <Link
                                    href="/raw-materials"
                                    className="text-indigo-600 hover:text-indigo-900"
                                >
                                    {t('Back')}
                                </Link>
                            </div>
                            <form onSubmit={submit}>
                                <div className="grid grid-cols-1 gap-6">
                                    <div>
                                        <label className="block text-sm font-medium text-gray-700 mb-2">
                                            {t('Name')}
                                        </label>
                                        <input
                                            type="text"
                                            value={data.name}
                                            onChange={(e) => setData('name', e.target.value)}
                                            className="w-full border-gray-300 rounded-md shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                                            required
                                        />
                                        {errors.name && (
                                            <p className="mt-1 text-sm text-red-600">{errors.name}</p>
                                        )}
                                    </div>
                                    <div>
                                        <label className="block text-sm font-medium text-gray-700 mb-2">
                                            {t('Quantity')}
                                        </label>
                                        <input
                                            type="number"
                                            step="0.01"
                                            value={data.quantity_available}
                                            onChange={(e) => setData('quantity_available', e.target.value)}
                                            className="w-full border-gray-300 rounded-md shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                                            required
                                        />
                                        {errors.quantity_available && (
                                            <p className="mt-1 text-sm text-red-600">{errors.quantity_available}</p>
                                        )}
                                    </div>
                                    <div>
                                        <label className="block text-sm font-medium text-gray-700 mb-2">
                                            {t('Unit')}
                                        </label>
                                        <input
                                            type="text"
                                            value={data.unit}
                                            onChange={(e) => setData('unit', e.target.value)}
                                            className="w-full border-gray-300 rounded-md shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                                            required
                                        />
                                        {errors.unit && (
                                            <p className="mt-1 text-sm text-red-600">{errors.unit}</p>
                                        )}
                                    </div>
                                    <div>
                                        <label className="block text-sm font-medium text-gray-700 mb-2">
                                            {t('Minimum Quantity')}
                                        </label>
                                        <input
                                            type="number"
                                            step="0.01"
                                            value={data.min_quantity}
                                            onChange={(e) => setData('min_quantity', e.target.value)}
                                            className="w-full border-gray-300 rounded-md shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                                            required
                                        />
                                        {errors.min_quantity && (
                                            <p className="mt-1 text-sm text-red-600">{errors.min_quantity}</p>
                                        )}
                                    </div>
                                </div>
                                <div className="mt-6 flex justify-end space-x-4">
                                    <Link
                                        href="/raw-materials"
                                        className="px-4 py-2 border border-gray-300 rounded-md text-gray-700 hover:bg-gray-50"
                                    >
                                        {t('Cancel')}
                                    </Link>
                                    <button
                                        type="submit"
                                        disabled={processing}
                                        className="px-4 py-2 bg-indigo-600 text-white rounded-md hover:bg-indigo-700 disabled:opacity-50"
                                    >
                                        {processing ? t('Processing...') : t('Save')}
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </AuthenticatedLayout>
    );
}

