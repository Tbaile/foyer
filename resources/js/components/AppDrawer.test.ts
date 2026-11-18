import { describe, expect, it } from 'vite-plus/test';
import { page, userEvent } from 'vite-plus/test/browser/context';
import { render } from 'vitest-browser-vue';
import { h } from 'vue';

import AppDrawer from '@/components/AppDrawer.vue';
import { createAppI18n } from '@/i18n';

async function renderDrawer() {
    const screen = await render(AppDrawer, {
        props: { isShown: false, title: 'Create user' },
        slots: {
            default: () => [
                h('input', { 'aria-label': 'Disabled field', disabled: true }),
                h('input', { 'aria-label': 'Name' }),
                h('input', { 'aria-label': 'Email address' }),
            ],
            footer: () => h('button', { type: 'button' }, 'Save'),
        },
        global: { plugins: [createAppI18n('en')] },
    });
    await screen.rerender({ isShown: true });

    return screen;
}

describe('AppDrawer', () => {
    it('focuses the first enabled field once it has opened', async () => {
        await renderDrawer();

        await expect.element(page.getByLabelText('Name')).toHaveFocus();
    });

    it('emits close on Escape', async () => {
        const screen = await renderDrawer();
        await expect.element(page.getByLabelText('Name')).toHaveFocus();

        await userEvent.keyboard('{Escape}');

        expect(screen.emitted('close')).toHaveLength(1);
    });
});
