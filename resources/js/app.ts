import { config, library } from '@fortawesome/fontawesome-svg-core';
import {
    faCircleExclamation,
    faEye,
    faEyeSlash,
    faXmark,
} from '@fortawesome/free-solid-svg-icons';
import { createInertiaApp } from '@inertiajs/vue3';

import { createAppI18n } from '@/i18n';
import AppLayout from '@/layouts/AppLayout.vue';

config.autoAddCss = false;
// @nethesis/vue-components references these by name (['fas', '...']), so they must be in the library on server and client.
library.add(faCircleExclamation, faEye, faEyeSlash, faXmark);

const appName = import.meta.env.VITE_APP_NAME || 'Foyer';

void createInertiaApp({
    title: (title) => (title ? `${title} - ${appName}` : appName),
    // Sign in and the kiosk desk are full screen, without the menu.
    layout: (name) =>
        name.startsWith('auth/') || name.startsWith('kiosk/')
            ? null
            : AppLayout,
    withApp: (app, { page }) => {
        // shortcut: locale is read once per page load, add a router 'navigate' listener if a locale switcher is added
        app.use(createAppI18n(page.props.locale));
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
