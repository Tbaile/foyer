import { useColorMode } from '@vueuse/core';
import { computed } from 'vue';

/** Also read by the inline script in app.blade.php, which applies the theme before the app loads. */
export const themeStorageKey = 'foyer-theme';

/**
 * The light or dark theme: it follows the system until the user picks one, and
 * reset() goes back to following the system.
 */
export function useTheme() {
    const { store, state } = useColorMode({ storageKey: themeStorageKey });

    const isDark = computed(() => state.value === 'dark');

    return {
        isDark,
        isSystemTheme: computed(() => store.value === 'auto'),
        toggle: () => (store.value = isDark.value ? 'light' : 'dark'),
        reset: () => (store.value = 'auto'),
    };
}
