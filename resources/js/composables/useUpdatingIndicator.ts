import { tryOnScopeDispose } from '@vueuse/core';
import { ref } from 'vue';

// From Nebula's loading guidelines: a quicker reload shows nothing, and a shown spinner doesn't just flash.
const delayMs = 500;
const minShownMs = 500;

/**
 * Whether to show "Updating…" while data already on screen reloads, such as a filtered table.
 * Call `start` when the reload begins and `stop` when it ends.
 */
export function useUpdatingIndicator() {
    const isShown = ref(false);
    let shownAt = 0;
    let timer: ReturnType<typeof setTimeout> | undefined;

    function start() {
        // A reload that replaces a cancelled one keeps a shown spinner, without waiting again.
        clearTimeout(timer);
        if (!isShown.value) {
            timer = setTimeout(() => {
                isShown.value = true;
                shownAt = Date.now();
            }, delayMs);
        }
    }

    function stop() {
        clearTimeout(timer);
        if (isShown.value) {
            timer = setTimeout(
                () => (isShown.value = false),
                Math.max(0, minShownMs - (Date.now() - shownAt)),
            );
        }
    }

    tryOnScopeDispose(() => clearTimeout(timer));

    return { isShown, start, stop };
}
