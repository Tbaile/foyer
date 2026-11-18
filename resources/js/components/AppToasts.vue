<script setup lang="ts">
import type { NeNotificationV2 } from '@nethesis/vue-components';
import { NeToastNotificationV2 } from '@nethesis/vue-components';
import { useI18n } from 'vue-i18n';

defineProps<{ toasts: NeNotificationV2[] }>();

const emit = defineEmits<{ close: [id: string] }>();

const { t } = useI18n();
</script>

<template>
    <!-- Always in the page, so screen readers announce the toasts added to it -->
    <div
        class="pointer-events-none fixed inset-x-4 bottom-4 z-50 flex flex-col gap-3 sm:right-6 sm:left-auto sm:w-96"
        role="status"
        aria-live="polite"
    >
        <TransitionGroup
            enter-active-class="transition duration-300 ease-out motion-reduce:transition-none"
            enter-from-class="translate-y-2 opacity-0"
            leave-active-class="transition duration-200 ease-in motion-reduce:transition-none"
            leave-to-class="opacity-0"
        >
            <NeToastNotificationV2
                v-for="toast in toasts"
                :key="toast.id"
                class="pointer-events-auto"
                :notification="toast"
                :sr-close-label="t('common.close')"
                show-close-button
                @close="emit('close', toast.id)"
            />
        </TransitionGroup>
    </div>
</template>
