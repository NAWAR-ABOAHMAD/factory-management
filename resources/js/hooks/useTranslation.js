import { usePage } from '@inertiajs/react';

export function useTranslation() {
    const { translations, locale } = usePage().props;

    const t = (key) => {
        if (translations && translations[key]) {
            return translations[key];
        }
        return key;
    };

    return { t, locale };
}

