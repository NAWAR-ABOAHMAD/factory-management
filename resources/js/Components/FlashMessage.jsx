import React, { useEffect, useState } from 'react';
import { usePage } from '@inertiajs/react';

export default function FlashMessage() {
    const { flash } = usePage().props;
    const [visible, setVisible] = useState(true);

    useEffect(() => {
        setVisible(true);
        if (flash?.success || flash?.error) {
            const timer = setTimeout(() => setVisible(false), 5000);
            return () => clearTimeout(timer);
        }
    }, [flash]);

    if (!flash || !visible) return null;

    return (
        <div className="fixed top-4 right-4 z-50">
            {flash.success && (
                <div className="bg-green-500 text-white px-6 py-3 rounded-lg mb-2">
                    {flash.success}
                </div>
            )}
            {flash.error && (
                <div className="bg-red-500 text-white px-6 py-3 rounded-lg mb-2">
                    {flash.error}
                </div>
            )}
        </div>
    );
}
