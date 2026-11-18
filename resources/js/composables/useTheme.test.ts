import { beforeEach, describe, expect, it } from 'vite-plus/test';
import { effectScope, nextTick } from 'vue';

import { themeStorageKey, useTheme } from '@/composables/useTheme';

function withTheme() {
    return effectScope().run(() => useTheme())!;
}

describe('useTheme', () => {
    beforeEach(() => localStorage.removeItem(themeStorageKey));

    it('follows the system theme until the user picks one', async () => {
        const theme = withTheme();
        expect(theme.isSystemTheme.value).toBe(true);
        const wasDark = theme.isDark.value;

        theme.toggle();
        await nextTick();

        expect(theme.isSystemTheme.value).toBe(false);
        expect(theme.isDark.value).toBe(!wasDark);
        expect(document.documentElement.classList.contains('dark')).toBe(
            !wasDark,
        );
        expect(localStorage.getItem(themeStorageKey)).toBe(
            wasDark ? 'light' : 'dark',
        );
    });

    it('goes back to the system theme on reset', async () => {
        const theme = withTheme();
        const systemIsDark = theme.isDark.value;
        theme.toggle();
        await nextTick();

        theme.reset();
        await nextTick();

        expect(theme.isSystemTheme.value).toBe(true);
        expect(theme.isDark.value).toBe(systemIsDark);
    });
});
