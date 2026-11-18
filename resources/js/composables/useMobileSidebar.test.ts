import { describe, expect, it } from 'vite-plus/test';
import { page } from 'vite-plus/test/browser/context';
import { effectScope, nextTick } from 'vue';

import { useMobileSidebar } from '@/composables/useMobileSidebar';

function withSidebar() {
    return effectScope().run(() => useMobileSidebar())!;
}

describe('useMobileSidebar', () => {
    it('closes on a page visit', () => {
        const sidebar = withSidebar();
        sidebar.open();

        document.dispatchEvent(
            new CustomEvent('inertia:navigate', { detail: { page: {} } }),
        );

        expect(sidebar.isOpen.value).toBe(false);
    });

    it('closes when the window widens to show the fixed sidebar', async () => {
        await page.viewport(375, 800);
        const sidebar = withSidebar();
        sidebar.open();

        await page.viewport(1280, 800);
        await expect.poll(() => sidebar.isOpen.value).toBe(false);
        await nextTick();
    });
});
