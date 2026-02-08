import React, { useEffect } from 'react';
import { usePage } from '@inertiajs/react';

export default function FlashMessage() {
    const { flash } = usePage().props;

    useEffect(() => {
        if (flash?.success || flash?.error) {
            const timer = setTimeout(() => {
                // Auto-hide after 5 seconds
            }, 5000);
            return () => clearTimeout(timer);
        }
    }, [flash]);

    if (!flash) return null;

    return (
        <div className="fixed top-4 right-4 z-50">
            {flash.success && (
                <div className="bg-green-500 text-white px-6 py-3 rounded-lg shadow-lg mb-2">
                    {flash.success}
                </div>
            )}
            {flash.error && (
                <div className="bg-red-500 text-white px-6 py-3 rounded-lg shadow-lg mb-2">
                    {flash.error}
                </div>
            )}
        </div>
    );
}

