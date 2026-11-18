import { faHouse, faUserGroup } from '@fortawesome/free-solid-svg-icons';
import { describe, expect, it } from 'vite-plus/test';
import { render } from 'vitest-browser-vue';

import AppSidebar from '@/components/AppSidebar.vue';
import { createAppI18n } from '@/i18n';
import type { MenuItem } from '@/lib/menu';

const items: MenuItem[] = [
    { labelKey: 'dashboard.title', icon: faHouse, url: '/dashboard' },
    { labelKey: 'users.title', icon: faUserGroup, url: '/users' },
];

describe('AppSidebar', () => {
    it('marks the item of the current page, including its subpages', async () => {
        const screen = await render(AppSidebar, {
            props: {
                appName: 'Foyer',
                items,
                currentUrl: '/users/3?tab=roles',
            },
            global: { plugins: [createAppI18n('en')] },
        });

        await expect
            .element(screen.getByRole('link', { name: 'Users' }))
            .toHaveAttribute('aria-current', 'page');
        await expect
            .element(screen.getByRole('link', { name: 'Dashboard' }))
            .not.toHaveAttribute('aria-current');
    });
});
