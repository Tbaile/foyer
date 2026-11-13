import { config } from '@fortawesome/fontawesome-svg-core';
import { createInertiaApp } from '@inertiajs/vue3';

config.autoAddCss = false;

const appName = import.meta.env.VITE_APP_NAME || 'Foyer';

void createInertiaApp({
    title: (title) => (title ? `${title} - ${appName}` : appName),
    withApp: (app) => {
        app.directive('focus', {
            mounted: (el: HTMLElement, shouldFocus) => {
                if (shouldFocus.value !== false) {
                    el.focus();
                }
            },
        });
    },
    progress: {
        color: '#4B5563',
    },
});
