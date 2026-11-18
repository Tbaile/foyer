import { describe, expect, it } from 'vite-plus/test';
import { page } from 'vite-plus/test/browser/context';
import { render } from 'vitest-browser-vue';

import TemporaryPasswordModal from '@/components/TemporaryPasswordModal.vue';
import { createAppI18n } from '@/i18n';

describe('TemporaryPasswordModal', () => {
    it('shows the temporary password of the new user and copies it', async () => {
        const screen = await render(TemporaryPasswordModal, {
            props: {
                visible: false,
                name: 'Marco Rossi',
                password: 'Tmp-Pass-123!',
            },
            global: { plugins: [createAppI18n('en')] },
        });
        await screen.rerender({ visible: true });

        await expect
            .element(
                page.getByText(
                    /Share this temporary password with Marco Rossi/,
                ),
            )
            .toBeVisible();
        await expect
            .element(page.getByLabelText('Temporary password'))
            .toHaveValue('Tmp-Pass-123!');

        await page.getByRole('button', { name: 'Copy password' }).click();

        await expect
            .element(page.getByRole('button', { name: 'Password copied' }))
            .toBeVisible();
    });
});
