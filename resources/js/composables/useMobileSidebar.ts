import { router } from '@inertiajs/vue3';
import { tryOnScopeDispose, useMediaQuery, whenever } from '@vueuse/core';
import { ref } from 'vue';

/**
 * Open state of the sidebar on small screens. Headless UI's Dialog closes it on
 * Escape and outside clicks; this also closes it on a page visit and when the
 * window widens to `lg`, where the sidebar is always visible.
 */
export function useMobileSidebar() {
    const isOpen = ref(false);
    const close = () => (isOpen.value = false);

    whenever(useMediaQuery('(min-width: 64rem)'), close);
    tryOnScopeDispose(router.on('navigate', close));

    return { isOpen, open: () => (isOpen.value = true), close };
}
