import { describe, expect, it } from 'vite-plus/test';
import { userEvent } from 'vite-plus/test/browser/context';
import { render } from 'vitest-browser-vue';
import { h, reactive } from 'vue';

import ChangePasswordForm from '@/components/ChangePasswordForm.vue';
import { createAppI18n } from '@/i18n';

async function renderForm() {
    const fields = reactive({
        current_password: 'password',
        password: '',
        password_confirmation: '',
        revoke_other_sessions: false,
    });
    const submits = { count: 0 };
    // The submit button sits outside the form, as in the drawer footer.
    const screen = await render(
        () => [
            h(ChangePasswordForm, {
                id: 'form',
                fields,
                errors: {},
                onSubmit: () => submits.count++,
            }),
            h('button', { type: 'submit', form: 'form' }, 'Save'),
        ],
        { global: { plugins: [createAppI18n('en')] } },
    );

    return { screen, fields, submits };
}

describe('ChangePasswordForm', () => {
    it('submits only a valid, confirmed password, with the revoke choice', async () => {
        const { screen, fields, submits } = await renderForm();
        const save = screen.getByRole('button', { name: 'Save' });

        await userEvent.fill(screen.getByLabelText('New password'), 'short');
        await save.click();
        await expect
            .element(
                screen.getByText(
                    'Choose a password that meets all requirements',
                ),
            )
            .toBeVisible();

        await userEvent.fill(
            screen.getByLabelText('New password'),
            'New-secret-1!',
        );
        await userEvent.fill(
            screen.getByLabelText('Confirm new password'),
            'Other-secret-1!',
        );
        await save.click();
        await expect
            .element(screen.getByText('Passwords do not match'))
            .toBeVisible();
        expect(submits.count).toBe(0);

        await userEvent.fill(
            screen.getByLabelText('Confirm new password'),
            'New-secret-1!',
        );
        await screen.getByLabelText('Sign out of other sessions').click();
        await save.click();

        expect(submits.count).toBe(1);
        expect(fields.revoke_other_sessions).toBe(true);
    });
});
