import React from 'react';
import { Link, useForm } from '@inertiajs/react';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout';
import { useTranslation } from '@/hooks/useTranslation';

export default function Show({ order }) {
    const { t } = useTranslation();
    const { post, processing } = useForm();

    const updateStatus = (status) => {
        if (confirm(t('Are you sure?'))) {
            post(`/orders/${order.id}`, {
                data: { status },
                preserveScroll: true,
                onSuccess: () => {
                    // Reload the page to get updated order
                    window.location.reload();
                },
            });
        }
    };

    return (
        <AuthenticatedLayout>
            <div className="py-12">
                <div className="max-w-7xl mx-auto sm:px-6 lg:px-8">
                    <div className="bg-white overflow-hidden shadow-sm sm:rounded-lg mb-6">
                        <div className="p-6">
                            <div className="flex justify-between items-center mb-4">
                                <h2 className="text-2xl font-bold">{t('Order')} #{order.id}</h2>
                                <Link
                                    href="/orders"
                                    className="text-indigo-600 hover:text-indigo-900"
                                >
                                    {t('Back')}
                                </Link>
                            </div>
                            <div className="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                                <div>
                                    <p className="text-sm text-gray-500">{t('Supplier')}</p>
                                    <p className="text-lg font-semibold">{order.supplier?.name}</p>
                                </div>
                                <div>
                                    <p className="text-sm text-gray-500">{t('Status')}</p>
                                    <span className={`px-2 py-1 text-xs font-semibold rounded-full ${
                                        order.status === 'received' ? 'bg-green-100 text-green-800' :
                                        order.status === 'approved' ? 'bg-blue-100 text-blue-800' :
                                        order.status === 'pending' ? 'bg-yellow-100 text-yellow-800' :
                                        'bg-red-100 text-red-800'
                                    }`}>
                                        {t(order.status)}
                                    </span>
                                </div>
                                <div>
                                    <p className="text-sm text-gray-500">{t('Order Date')}</p>
                                    <p className="text-lg font-semibold">{order.order_date}</p>
                                </div>
                                <div>
                                    <p className="text-sm text-gray-500">{t('Total')}</p>
                                    <p className="text-lg font-semibold">{order.total}</p>
                                </div>
                            </div>
                            {order.status === 'pending' && (
                                <div className="flex space-x-2">
                                    <button
                                        onClick={() => updateStatus('approved')}
                                        disabled={processing}
                                        className="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-md text-sm"
                                    >
                                        {t('Approve')}
                                    </button>
                                    <button
                                        onClick={() => updateStatus('cancelled')}
                                        disabled={processing}
                                        className="bg-red-600 hover:bg-red-700 text-white px-4 py-2 rounded-md text-sm"
                                    >
                                        {t('Cancel')}
                                    </button>
                                </div>
                            )}
                            {order.status === 'approved' && (
                                <button
                                    onClick={() => updateStatus('received')}
                                    disabled={processing}
                                    className="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded-md text-sm"
                                >
                                    {t('Mark as Received')}
                                </button>
                            )}
                        </div>
                    </div>

                    <div className="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                        <div className="p-6">
                            <h3 className="text-xl font-bold mb-4">{t('Order Items')}</h3>
                            <div className="overflow-x-auto">
                                <table className="min-w-full divide-y divide-gray-200">
                                    <thead className="bg-gray-50">
                                        <tr>
                                            <th className="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">
                                                {t('Raw Materials')}
                                            </th>
                                            <th className="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">
                                                {t('Quantity')}
                                            </th>
                                            <th className="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">
                                                {t('Unit Price')}
                                            </th>
                                            <th className="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">
                                                {t('Total')}
                                            </th>
                                        </tr>
                                    </thead>
                                    <tbody className="bg-white divide-y divide-gray-200">
                                        {order.items && order.items.length > 0 ? (
                                            order.items.map((item) => (
                                                <tr key={item.id}>
                                                    <td className="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">
                                                        {item.raw_material?.name}
                                                    </td>
                                                    <td className="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                                        {item.quantity}
                                                    </td>
                                                    <td className="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                                        {item.unit_price}
                                                    </td>
                                                    <td className="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                                        {item.total}
                                                    </td>
                                                </tr>
                                            ))
                                        ) : (
                                            <tr>
                                                <td colSpan="4" className="px-6 py-4 text-center text-sm text-gray-500">
                                                    {t('No items found')}
                                                </td>
                                            </tr>
                                        )}
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </AuthenticatedLayout>
    );
}

