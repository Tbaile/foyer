import {
    afterEach,
    beforeEach,
    describe,
    expect,
    it,
    vi,
} from 'vite-plus/test';

import { useUpdatingIndicator } from '@/composables/useUpdatingIndicator';

describe('useUpdatingIndicator', () => {
    beforeEach(() => vi.useFakeTimers());
    afterEach(() => vi.useRealTimers());

    it('shows nothing for a reload quicker than half a second', () => {
        const { isShown, start, stop } = useUpdatingIndicator();

        start();
        vi.advanceTimersByTime(400);
        stop();
        vi.advanceTimersByTime(1000);

        expect(isShown.value).toBe(false);
    });

    it('shows a slow reload for at least half a second', () => {
        const { isShown, start, stop } = useUpdatingIndicator();

        start();
        vi.advanceTimersByTime(500);
        expect(isShown.value).toBe(true);

        vi.advanceTimersByTime(100);
        stop();
        vi.advanceTimersByTime(399);
        expect(isShown.value).toBe(true);

        vi.advanceTimersByTime(1);
        expect(isShown.value).toBe(false);
    });

    it('stays shown when a new reload replaces the one on screen', () => {
        const { isShown, start, stop } = useUpdatingIndicator();

        start();
        vi.advanceTimersByTime(600);
        stop();
        start();
        vi.advanceTimersByTime(1000);

        expect(isShown.value).toBe(true);
    });
});
