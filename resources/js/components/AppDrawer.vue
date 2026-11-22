<script setup lang="ts">
import { faXmark } from '@fortawesome/free-solid-svg-icons';
import { FontAwesomeIcon } from '@fortawesome/vue-fontawesome';
import {
    Dialog,
    DialogPanel,
    DialogTitle,
    TransitionChild,
    TransitionRoot,
} from '@headlessui/vue';
import { NeButton } from '@nethesis/vue-components';
import { useTemplateRef } from 'vue';
import { useI18n } from 'vue-i18n';

defineProps<{ isShown: boolean; title: string }>();

// `closed` fires once the panel has slid out and focus is back where it was before opening.
const emit = defineEmits<{ close: []; closed: [] }>();

const { t } = useI18n();

const body = useTemplateRef('body');

// After the slide-in, so focusing doesn't scroll the panel while it moves.
function focusFirstField() {
    body.value
        ?.querySelector<HTMLElement>(
            'input:not([disabled]), textarea:not([disabled]), select:not([disabled])',
        )
        ?.focus();
}
</script>

<template>
    <TransitionRoot :show="isShown" as="template" @after-leave="emit('closed')">
        <Dialog class="relative z-50" @close="emit('close')">
            <TransitionChild
                as="template"
                enter="transition-opacity duration-300 ease-linear motion-reduce:transition-none"
                enter-from="opacity-0"
                enter-to="opacity-100"
                leave="transition-opacity duration-300 ease-linear motion-reduce:transition-none"
                leave-from="opacity-100"
                leave-to="opacity-0"
            >
                <div
                    class="fixed inset-0 bg-gray-500/75 dark:bg-gray-700/75"
                    aria-hidden="true"
                />
            </TransitionChild>
            <div class="fixed inset-y-0 right-0 flex max-w-full pl-10 sm:pl-16">
                <TransitionChild
                    as="template"
                    enter="transition duration-300 ease-in-out motion-reduce:transition-none"
                    enter-from="translate-x-full"
                    enter-to="translate-x-0"
                    leave="transition duration-300 ease-in-out motion-reduce:transition-none"
                    leave-from="translate-x-0"
                    leave-to="translate-x-full"
                    @after-enter="focusFirstField"
                >
                    <DialogPanel
                        class="flex h-full w-screen max-w-lg flex-col bg-elevation-0 shadow-xl"
                    >
                        <div
                            class="flex items-center justify-between gap-4 border-b border-gray-200 px-6 py-4 dark:border-gray-700"
                        >
                            <DialogTitle as="h2" class="text-lg font-medium">
                                {{ title }}
                            </DialogTitle>
                            <NeButton kind="tertiary" @click="emit('close')">
                                <template #prefix>
                                    <FontAwesomeIcon
                                        :icon="faXmark"
                                        aria-hidden="true"
                                    />
                                </template>
                                {{ t('common.close') }}
                            </NeButton>
                        </div>
                        <div
                            ref="body"
                            class="flex-1 overflow-y-auto px-6 py-6"
                        >
                            <slot />
                        </div>
                        <div
                            v-if="$slots.footer"
                            class="flex justify-end gap-3 border-t border-gray-200 px-6 py-4 dark:border-gray-700"
                        >
                            <slot name="footer" />
                        </div>
                    </DialogPanel>
                </TransitionChild>
            </div>
        </Dialog>
    </TransitionRoot>
</template>
