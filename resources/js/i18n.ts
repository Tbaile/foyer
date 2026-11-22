import { createI18n } from 'vue-i18n';

import en from '@/locales/en.json';
import it from '@/locales/it.json';

const datetimeFormats = {
    short: { year: 'numeric', month: 'short', day: 'numeric' },
    time: { hour: '2-digit', minute: '2-digit' },
    long: {
        year: 'numeric',
        month: 'long',
        day: 'numeric',
        weekday: 'long',
        hour: 'numeric',
        minute: 'numeric',
    },
} as const;

const numberFormats = {
    decimal: { style: 'decimal', maximumFractionDigits: 2 },
    percent: { style: 'percent', maximumFractionDigits: 1 },
} as const;

export type MessageSchema = typeof en;
export type DatetimeSchema = typeof datetimeFormats;
export type NumberSchema = typeof numberFormats;

/** One instance per app, so SSR requests never share a locale. `locale` comes from Laravel's SetLocale middleware. */
export function createAppI18n(locale: string) {
    return createI18n({
        legacy: false,
        locale,
        fallbackLocale: 'en',
        messages: { en, it: it satisfies MessageSchema },
        datetimeFormats: { en: datetimeFormats, it: datetimeFormats },
        numberFormats: { en: numberFormats, it: numberFormats },
    });
}
