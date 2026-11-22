import { describe, expect, it } from 'vite-plus/test';
import { userEvent } from 'vite-plus/test/browser/context';
import { render } from 'vitest-browser-vue';
import { h, ref } from 'vue';

import type { CheckInResult } from '@/components/CheckInSearch.vue';
import CheckInSearch from '@/components/CheckInSearch.vue';
import { createAppI18n } from '@/i18n';

const mario: CheckInResult = {
    id: 1,
    first_name: 'Mario',
    last_name: 'Rossi',
    company: 'Acme',
    checked_in_at: null,
    checked_in_by: null,
};
const luca: CheckInResult = {
    id: 2,
    first_name: 'Luca',
    last_name: 'Rossi',
    company: 'Globex',
    checked_in_at: '2026-10-09T09:42:00+02:00',
    checked_in_by: 'Marco',
};
const giulia: CheckInResult = {
    ...mario,
    id: 3,
    first_name: 'Giulia',
    last_name: 'Rosati',
};

async function renderSearch(results: CheckInResult[], canAddWalkIn = false) {
    const search = ref('ros');
    const checkedIn: CheckInResult[] = [];
    const undone: CheckInResult[] = [];
    const walkIns = { count: 0 };
    const screen = await render(
        () =>
            h(CheckInSearch, {
                modelValue: search.value,
                'onUpdate:modelValue': (value: string) =>
                    (search.value = value),
                results,
                busyId: null,
                canAddWalkIn,
                onAddWalkIn: () => walkIns.count++,
                onCheckIn: (attendee: CheckInResult) =>
                    checkedIn.push(attendee),
                onUndo: (attendee: CheckInResult) => undone.push(attendee),
            }),
        {
            global: {
                plugins: [createAppI18n('en')],
                // As registered in app.ts: the search takes the focus when the desk opens.
                directives: {
                    focus: { mounted: (el: HTMLElement) => el.focus() },
                },
            },
        },
    );

    await screen.getByRole('searchbox').click();

    return { screen, search, checkedIn, undone, walkIns };
}

describe('CheckInSearch', () => {
    it('checks in the first result with Enter', async () => {
        const { checkedIn } = await renderSearch([mario, giulia]);

        await userEvent.keyboard('{Enter}');

        expect(checkedIn).toEqual([mario]);
    });

    it('starts from the first attendee still to check in', async () => {
        const { checkedIn } = await renderSearch([luca, mario]);

        await userEvent.keyboard('{Enter}');

        expect(checkedIn).toEqual([mario]);
    });

    it('moves to another result with the arrows, skipping no one', async () => {
        const { checkedIn } = await renderSearch([mario, luca, giulia]);

        await userEvent.keyboard('{ArrowDown}{ArrowDown}{ArrowDown}{Enter}');

        expect(checkedIn).toEqual([giulia]);
    });

    it('never checks in twice: Enter arms the undo, a second Enter confirms it', async () => {
        const { screen, checkedIn, undone } = await renderSearch([luca]);

        await userEvent.keyboard('{Enter}');
        expect(checkedIn).toEqual([]);
        expect(undone).toEqual([]);
        await expect
            .element(screen.getByRole('button', { name: 'Confirm undo' }))
            .toBeVisible();

        await userEvent.keyboard('{Enter}');
        expect(undone).toEqual([luca]);
    });

    it('drops an armed undo when the highlight moves', async () => {
        const { screen, undone } = await renderSearch([luca, mario]);

        await userEvent.keyboard('{ArrowUp}{Enter}{ArrowDown}{ArrowUp}{Enter}');

        expect(undone).toEqual([]);
        await expect
            .element(screen.getByRole('button', { name: 'Confirm undo' }))
            .toBeVisible();
    });

    it('asks for a second click on the row too', async () => {
        const { screen, undone } = await renderSearch([luca]);

        await screen.getByRole('button', { name: 'Undo check-in' }).click();
        expect(undone).toEqual([]);

        await screen.getByRole('button', { name: 'Confirm undo' }).click();
        expect(undone).toEqual([luca]);
    });

    it('clears the search with Esc', async () => {
        const { search } = await renderSearch([mario]);

        await userEvent.keyboard('{Escape}');

        expect(search.value).toBe('');
    });

    it('tells the staff when no one matches', async () => {
        const { screen } = await renderSearch([]);

        await expect
            .element(screen.getByText('No attendees found'))
            .toBeVisible();
    });

    it('offers to add a walk-in when no one matches', async () => {
        const { screen, walkIns } = await renderSearch([], true);

        await screen.getByRole('button', { name: 'Add walk-in' }).click();

        expect(walkIns.count).toBe(1);
    });

    it('adds a walk-in with Ctrl+Enter instead of checking someone in', async () => {
        const { checkedIn, walkIns } = await renderSearch([mario], true);

        await userEvent.keyboard('{Control>}{Enter}{/Control}');

        expect(walkIns.count).toBe(1);
        expect(checkedIn).toEqual([]);
    });
});
