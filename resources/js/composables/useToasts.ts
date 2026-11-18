import type { NeNotificationV2 } from '@nethesis/vue-components';
import { createGlobalState } from '@vueuse/core';
import { ref } from 'vue';

export type Toast = Pick<NeNotificationV2, 'kind' | 'title' | 'description'>;

const hideAfterMs = 5000;

/**
 * The toasts on screen, shared by the whole app. AppLayout shows the ones
 * the server flashes.
 */
export const useToasts = createGlobalState(() => {
    const toasts = ref<NeNotificationV2[]>([]);
    let lastId = 0;

    function dismiss(id: string) {
        toasts.value = toasts.value.filter((toast) => toast.id !== id);
    }

    /**
     * @param delayMs wait this long first, such as for a closing drawer or modal
     */
    function show(toast: Toast, delayMs = 0) {
        const id = `toast-${++lastId}`;

        setTimeout(() => {
            toasts.value = [...toasts.value, { ...toast, id }];
            setTimeout(() => dismiss(id), hideAfterMs);
        }, delayMs);
    }

    return { toasts, show, dismiss };
});
