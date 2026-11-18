<script setup lang="ts">
import { faBars, faXmark } from '@fortawesome/free-solid-svg-icons';
import { FontAwesomeIcon } from '@fortawesome/vue-fontawesome';
import {
    Dialog,
    DialogPanel,
    DialogTitle,
    TransitionChild,
    TransitionRoot,
} from '@headlessui/vue';
import { router, useForm, usePage } from '@inertiajs/vue3';
import { NeButton } from '@nethesis/vue-components';
import { tryOnScopeDispose } from '@vueuse/core';
import { computed, ref } from 'vue';
import { useI18n } from 'vue-i18n';

import AppDrawer from '@/components/AppDrawer.vue';
import AppSidebar from '@/components/AppSidebar.vue';
import AppToasts from '@/components/AppToasts.vue';
import AppUserMenu from '@/components/AppUserMenu.vue';
import ChangePasswordForm from '@/components/ChangePasswordForm.vue';
import { useMobileSidebar } from '@/composables/useMobileSidebar';
import { useTheme } from '@/composables/useTheme';
import { useToasts } from '@/composables/useToasts';
import { visibleMenuItems } from '@/lib/menu';
import { logout } from '@/routes';
import { update as updatePassword } from '@/routes/password';

const { t } = useI18n();

const page = usePage();

const sidebarProps = computed(() => ({
    appName: page.props.name,
    items: visibleMenuItems(page.props.auth.permissions),
    currentUrl: page.url,
}));

const signOutForm = useForm({});

function signOut() {
    signOutForm.submit(logout());
}

const isPasswordDrawerShown = ref(false);

const passwordForm = useForm({
    current_password: '',
    password: '',
    password_confirmation: '',
    revoke_other_sessions: false,
});

function openPasswordDrawer() {
    passwordForm.reset();
    passwordForm.clearErrors();
    isPasswordDrawerShown.value = true;
}

function changePassword() {
    passwordForm.submit(updatePassword(), {
        preserveScroll: true,
        onSuccess: () => (isPasswordDrawerShown.value = false),
    });
}

const toasts = useToasts();

// Server toasts follow an action, which often closes a drawer or a modal: wait for it to slide out.
tryOnScopeDispose(
    router.on('flash', (event) => {
        if (event.detail.flash.toast) {
            toasts.show(event.detail.flash.toast, 500);
        }
    }),
);

const mobileSidebar = useMobileSidebar();

const theme = useTheme();
</script>

<template>
    <div class="min-h-dvh bg-elevation-1">
        <!-- small screens: the sidebar slides in over the page -->
        <TransitionRoot :show="mobileSidebar.isOpen.value" as="template">
            <Dialog
                class="relative z-50 lg:hidden"
                @close="mobileSidebar.close"
            >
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
                <div class="fixed inset-0 flex">
                    <TransitionChild
                        as="template"
                        enter="transition duration-300 ease-in-out motion-reduce:transition-none"
                        enter-from="-translate-x-full"
                        enter-to="translate-x-0"
                        leave="transition duration-300 ease-in-out motion-reduce:transition-none"
                        leave-from="translate-x-0"
                        leave-to="-translate-x-full"
                    >
                        <DialogPanel
                            class="relative flex w-full max-w-xs flex-col bg-elevation-0"
                        >
                            <DialogTitle class="sr-only">
                                {{ t('layout.main_menu') }}
                            </DialogTitle>
                            <!-- on the row of the app name -->
                            <div class="absolute top-4 right-4">
                                <NeButton
                                    kind="tertiary"
                                    @click="mobileSidebar.close"
                                >
                                    <template #prefix>
                                        <FontAwesomeIcon
                                            :icon="faXmark"
                                            aria-hidden="true"
                                        />
                                    </template>
                                    {{ t('layout.close_menu') }}
                                </NeButton>
                            </div>
                            <AppSidebar v-bind="sidebarProps" />
                        </DialogPanel>
                    </TransitionChild>
                </div>
            </Dialog>
        </TransitionRoot>

        <!-- large screens: the sidebar is always visible -->
        <aside
            class="fixed inset-y-0 left-0 hidden w-64 border-r border-gray-200 bg-elevation-0 lg:block dark:border-gray-700"
        >
            <AppSidebar v-bind="sidebarProps" />
        </aside>

        <div class="lg:pl-64">
            <header
                class="sticky top-0 z-40 flex h-16 items-center gap-4 border-b border-gray-200 bg-elevation-0 px-4 sm:px-6 lg:px-8 dark:border-gray-700"
            >
                <NeButton
                    kind="tertiary"
                    class="lg:hidden"
                    :aria-expanded="mobileSidebar.isOpen.value"
                    @click="mobileSidebar.open"
                >
                    <template #prefix>
                        <FontAwesomeIcon :icon="faBars" aria-hidden="true" />
                    </template>
                    {{ t('layout.open_menu') }}
                </NeButton>
                <div class="ml-auto">
                    <AppUserMenu
                        :name="page.props.auth.user.name"
                        :email="page.props.auth.user.email"
                        :is-dark="theme.isDark.value"
                        :is-system-theme="theme.isSystemTheme.value"
                        @toggle-theme="theme.toggle"
                        @reset-theme="theme.reset"
                        @change-password="openPasswordDrawer"
                        @sign-out="signOut"
                    />
                </div>
            </header>
            <main class="px-4 py-8 sm:px-6 lg:px-8">
                <!-- the @container lets pages lay out by the space they have, not by the viewport -->
                <div class="@container mx-auto max-w-7xl">
                    <slot />
                </div>
            </main>
        </div>

        <AppDrawer
            :is-shown="isPasswordDrawerShown"
            :title="t('change_password.title')"
            @close="isPasswordDrawerShown = false"
        >
            <ChangePasswordForm
                id="change-password-form"
                v-model:fields="passwordForm"
                :errors="passwordForm.errors"
                :disabled="passwordForm.processing"
                @submit="changePassword"
            />
            <template #footer>
                <NeButton
                    kind="tertiary"
                    size="lg"
                    :disabled="passwordForm.processing"
                    @click="isPasswordDrawerShown = false"
                >
                    {{ t('common.cancel') }}
                </NeButton>
                <NeButton
                    type="submit"
                    form="change-password-form"
                    kind="primary"
                    size="lg"
                    :disabled="passwordForm.processing"
                    :loading="passwordForm.processing"
                >
                    {{ t('change_password.submit') }}
                </NeButton>
            </template>
        </AppDrawer>

        <AppToasts :toasts="toasts.toasts.value" @close="toasts.dismiss" />
    </div>
</template>
