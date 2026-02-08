import React, { useState } from 'react';
import { Link, useForm } from '@inertiajs/react';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout';
import { useTranslation } from '@/hooks/useTranslation';

export default function Create({ suppliers, rawMaterials }) {
    const { t } = useTranslation();
    const [items, setItems] = useState([{ raw_material_id: '', quantity: '', unit_price: '' }]);
    
    const { data, setData, post, processing, errors } = useForm({
        supplier_id: '',
        order_date: new Date().toISOString().split('T')[0],
        expected_delivery_date: '',
        items: [],
    });

    const addItem = () => {
        setItems([...items, { raw_material_id: '', quantity: '', unit_price: '' }]);
    };

    const removeItem = (index) => {
        setItems(items.filter((_, i) => i !== index));
    };

    const updateItem = (index, field, value) => {
        const newItems = [...items];
        newItems[index][field] = value;
        if (field === 'quantity' || field === 'unit_price') {
            const qty = parseFloat(newItems[index].quantity) || 0;
            const price = parseFloat(newItems[index].unit_price) || 0;
            newItems[index].total = qty * price;
        }
        setItems(newItems);
    };

    const submit = (e) => {
        e.preventDefault();
        const validItems = items.filter(item => item.raw_material_id && item.quantity && item.unit_price);
        if (validItems.length === 0) {
            alert(t('Please add at least one item'));
            return;
        }
        setData('items', validItems);
        post('/orders');
    };

    return (
        <AuthenticatedLayout>
            <div className="py-12">
                <div className="max-w-7xl mx-auto sm:px-6 lg:px-8">
                    <div className="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                        <div className="p-6">
                            <div className="flex justify-between items-center mb-4">
                                <h2 className="text-2xl font-bold">{t('Create Order')}</h2>
                                <Link
                                    href="/orders"
                                    className="text-indigo-600 hover:text-indigo-900"
                                >
                                    {t('Back')}
                                </Link>
                            </div>
                            <form onSubmit={submit}>
                                <div className="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                                    <div>
                                        <label className="block text-sm font-medium text-gray-700 mb-2">
                                            {t('Supplier')}
                                        </label>
                                        <select
                                            value={data.supplier_id}
                                            onChange={(e) => setData('supplier_id', e.target.value)}
                                            className="w-full border-gray-300 rounded-md shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                                            required
                                        >
                                            <option value="">{t('Select Supplier')}</option>
                                            {suppliers && suppliers.map((supplier) => (
                                                <option key={supplier.id} value={supplier.id}>
                                                    {supplier.name}
                                                </option>
                                            ))}
                                        </select>
                                        {errors.supplier_id && (
                                            <p className="mt-1 text-sm text-red-600">{errors.supplier_id}</p>
                                        )}
                                    </div>
                                    <div>
                                        <label className="block text-sm font-medium text-gray-700 mb-2">
                                            {t('Order Date')}
                                        </label>
                                        <input
                                            type="date"
                                            value={data.order_date}
                                            onChange={(e) => setData('order_date', e.target.value)}
                                            className="w-full border-gray-300 rounded-md shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                                            required
                                        />
                                    </div>
                                    <div>
                                        <label className="block text-sm font-medium text-gray-700 mb-2">
                                            {t('Expected Delivery Date')}
                                        </label>
                                        <input
                                            type="date"
                                            value={data.expected_delivery_date}
                                            onChange={(e) => setData('expected_delivery_date', e.target.value)}
                                            className="w-full border-gray-300 rounded-md shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                                        />
                                    </div>
                                </div>

                                <div className="mb-6">
                                    <div className="flex justify-between items-center mb-4">
                                        <h3 className="text-lg font-semibold">{t('Order Items')}</h3>
                                        <button
                                            type="button"
                                            onClick={addItem}
                                            className="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded-md text-sm"
                                        >
                                            {t('Add Item')}
                                        </button>
                                    </div>
                                    {items.map((item, index) => (
                                        <div key={index} className="grid grid-cols-1 md:grid-cols-4 gap-4 mb-4 p-4 border rounded-lg">
                                            <div>
                                                <label className="block text-sm font-medium text-gray-700 mb-2">
                                                    {t('Raw Materials')}
                                                </label>
                                                <select
                                                    value={item.raw_material_id}
                                                    onChange={(e) => updateItem(index, 'raw_material_id', e.target.value)}
                                                    className="w-full border-gray-300 rounded-md shadow-sm"
                                                    required
                                                >
                                                    <option value="">{t('Select')}</option>
                                                    {rawMaterials && rawMaterials.map((material) => (
                                                        <option key={material.id} value={material.id}>
                                                            {material.name}
                                                        </option>
                                                    ))}
                                                </select>
                                            </div>
                                            <div>
                                                <label className="block text-sm font-medium text-gray-700 mb-2">
                                                    {t('Quantity')}
                                                </label>
                                                <input
                                                    type="number"
                                                    step="0.01"
                                                    value={item.quantity}
                                                    onChange={(e) => updateItem(index, 'quantity', e.target.value)}
                                                    className="w-full border-gray-300 rounded-md shadow-sm"
                                                    required
                                                />
                                            </div>
                                            <div>
                                                <label className="block text-sm font-medium text-gray-700 mb-2">
                                                    {t('Unit Price')}
                                                </label>
                                                <input
                                                    type="number"
                                                    step="0.01"
                                                    value={item.unit_price}
                                                    onChange={(e) => updateItem(index, 'unit_price', e.target.value)}
                                                    className="w-full border-gray-300 rounded-md shadow-sm"
                                                    required
                                                />
                                            </div>
                                            <div className="flex items-end">
                                                <button
                                                    type="button"
                                                    onClick={() => removeItem(index)}
                                                    className="bg-red-600 hover:bg-red-700 text-white px-4 py-2 rounded-md text-sm"
                                                >
                                                    {t('Remove')}
                                                </button>
                                            </div>
                                        </div>
                                    ))}
                                </div>

                                <div className="mt-6 flex justify-end space-x-4">
                                    <Link
                                        href="/orders"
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

