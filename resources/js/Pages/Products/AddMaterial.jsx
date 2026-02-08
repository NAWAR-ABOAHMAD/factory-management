import React from 'react';
import { Link, useForm } from '@inertiajs/react';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout';
import { useTranslation } from '@/hooks/useTranslation';

export default function AddMaterial({ product, rawMaterials }) {
    const { t } = useTranslation();
    const { data, setData, post, processing, errors } = useForm({
        raw_material_id: '',
        quantity_required: '',
    });

    const submit = (e) => {
        e.preventDefault();
        post(`/products/${product.id}/materials`);
    };

    return (
        <AuthenticatedLayout>
            <div className="py-12">
                <div className="max-w-7xl mx-auto sm:px-6 lg:px-8">
                    <div className="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                        <div className="p-6">
                            <div className="flex justify-between items-center mb-4">
                                <h2 className="text-2xl font-bold">{t('Add Material')} - {product.name}</h2>
                                <Link
                                    href={`/products/${product.id}`}
                                    className="text-indigo-600 hover:text-indigo-900"
                                >
                                    {t('Back')}
                                </Link>
                            </div>
                            <form onSubmit={submit}>
                                <div className="grid grid-cols-1 gap-6">
                                    <div>
                                        <label className="block text-sm font-medium text-gray-700 mb-2">
                                            {t('Raw Materials')}
                                        </label>
                                        <select
                                            value={data.raw_material_id}
                                            onChange={(e) => setData('raw_material_id', e.target.value)}
                                            className="w-full border-gray-300 rounded-md shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                                            required
                                        >
                                            <option value="">{t('Select')}</option>
                                            {rawMaterials && rawMaterials.map((material) => (
                                                <option key={material.id} value={material.id}>
                                                    {material.name} ({material.unit})
                                                </option>
                                            ))}
                                        </select>
                                        {errors.raw_material_id && (
                                            <p className="mt-1 text-sm text-red-600">{errors.raw_material_id}</p>
                                        )}
                                    </div>
                                    <div>
                                        <label className="block text-sm font-medium text-gray-700 mb-2">
                                            {t('Required Quantity')}
                                        </label>
                                        <input
                                            type="number"
                                            step="0.01"
                                            value={data.quantity_required}
                                            onChange={(e) => setData('quantity_required', e.target.value)}
                                            className="w-full border-gray-300 rounded-md shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                                            required
                                        />
                                        {errors.quantity_required && (
                                            <p className="mt-1 text-sm text-red-600">{errors.quantity_required}</p>
                                        )}
                                    </div>
                                </div>
                                <div className="mt-6 flex justify-end space-x-4">
                                    <Link
                                        href={`/products/${product.id}`}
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

