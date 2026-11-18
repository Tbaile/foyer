import {
    afterEach,
    beforeEach,
    describe,
    expect,
    it,
    vi,
} from 'vite-plus/test';

import { useToasts } from '@/composables/useToasts';

describe('useToasts', () => {
    beforeEach(() => vi.useFakeTimers());
    afterEach(() => {
        useToasts().toasts.value = [];
        vi.useRealTimers();
    });

    it('shows a toast after its delay and hides it five seconds later', () => {
        const { toasts, show } = useToasts();

        show({ kind: 'success', title: 'User deleted' }, 500);
        expect(toasts.value).toHaveLength(0);

        vi.advanceTimersByTime(500);
        expect(toasts.value).toMatchObject([
            { kind: 'success', title: 'User deleted' },
        ]);

        vi.advanceTimersByTime(5000);
        expect(toasts.value).toHaveLength(0);
    });

    it('stacks toasts and dismisses one by its id', () => {
        const { toasts, show, dismiss } = useToasts();

        show({ kind: 'success', title: 'User updated' });
        show({ kind: 'success', title: 'Password changed' });
        vi.advanceTimersByTime(0);
        dismiss(toasts.value[0]!.id);

        expect(toasts.value.map((toast) => toast.title)).toEqual([
            'Password changed',
        ]);
    });
});
