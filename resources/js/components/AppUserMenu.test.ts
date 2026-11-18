import { describe, expect, it } from 'vite-plus/test';
import { page } from 'vite-plus/test/browser/context';
import { render } from 'vitest-browser-vue';

import AppUserMenu from '@/components/AppUserMenu.vue';
import { createAppI18n } from '@/i18n';

async function renderMenu(theme: { isDark: boolean; isSystemTheme: boolean }) {
    const screen = await render(AppUserMenu, {
        props: { name: 'Alice Fox', email: 'alice@example.com', ...theme },
        global: { plugins: [createAppI18n('en')] },
    });

    return {
        screen,
        openMenu: () =>
            screen.getByRole('button', { name: /Open account menu/ }).click(),
    };
}

describe('AppUserMenu', () => {
    it('shows the initials, opens the account details and emits signOut', async () => {
        const { screen, openMenu } = await renderMenu({
            isDark: false,
            isSystemTheme: true,
        });
        await expect.element(screen.getByText('AF')).toBeVisible();

        await openMenu();
        // The menu is teleported to the body, outside the rendered component.
        await expect.element(page.getByText('alice@example.com')).toBeVisible();
        await page.getByRole('menuitem', { name: 'Sign out' }).click();

        expect(screen.emitted('signOut')).toHaveLength(1);
    });

    it('switches the theme, and offers the system one only after a choice', async () => {
        const { screen, openMenu } = await renderMenu({
            isDark: true,
            isSystemTheme: true,
        });

        await openMenu();
        await expect
            .element(page.getByRole('menuitem', { name: 'Use system theme' }))
            .not.toBeInTheDocument();
        await page
            .getByRole('menuitem', { name: 'Switch to light theme' })
            .click();
        expect(screen.emitted('toggleTheme')).toHaveLength(1);

        await screen.rerender({ isSystemTheme: false });
        await openMenu();
        await page.getByRole('menuitem', { name: 'Use system theme' }).click();

        expect(screen.emitted('resetTheme')).toHaveLength(1);
    });

    it('emits changePassword', async () => {
        const { screen, openMenu } = await renderMenu({
            isDark: false,
            isSystemTheme: true,
        });

        await openMenu();
        await page.getByRole('menuitem', { name: 'Change password' }).click();

        expect(screen.emitted('changePassword')).toHaveLength(1);
    });
});
