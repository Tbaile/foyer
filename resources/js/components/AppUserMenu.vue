<script setup lang="ts">
import {
    faArrowRightFromBracket,
    faArrowRotateLeft,
    faKey,
    faMoon,
    faSun,
} from '@fortawesome/free-solid-svg-icons';
import type { NeDropdownItem } from '@nethesis/vue-components';
import { NeAvatar, NeDropdown } from '@nethesis/vue-components';
import { computed } from 'vue';
import { useI18n } from 'vue-i18n';

import { dropdownIcon } from '@/lib/dropdown';
import { initials } from '@/lib/user';

const props = defineProps<{
    name: string;
    email: string;
    isDark: boolean;
    isSystemTheme: boolean;
}>();

const emit = defineEmits<{
    toggleTheme: [];
    resetTheme: [];
    changePassword: [];
    signOut: [];
}>();

const { t } = useI18n();

const items = computed<NeDropdownItem[]>(() => [
    {
        id: 'change-password',
        label: t('change_password.title'),
        icon: dropdownIcon(faKey),
        action: () => emit('changePassword'),
    },
    {
        id: 'toggle-theme',
        label: props.isDark ? t('layout.light_theme') : t('layout.dark_theme'),
        icon: dropdownIcon(props.isDark ? faSun : faMoon),
        action: () => emit('toggleTheme'),
    },
    // Only once the user has picked a theme, to go back to the system one.
    ...(props.isSystemTheme
        ? []
        : [
              {
                  id: 'reset-theme',
                  label: t('layout.system_theme'),
                  icon: dropdownIcon(faArrowRotateLeft),
                  action: () => emit('resetTheme'),
              },
          ]),
    { id: 'divider-sign-out' },
    {
        id: 'sign-out',
        label: t('layout.sign_out'),
        icon: dropdownIcon(faArrowRightFromBracket),
        action: () => emit('signOut'),
    },
]);
</script>

<template>
    <NeDropdown
        :items="items"
        align-to-right
        :open-menu-aria-label="t('layout.open_account_menu')"
    >
        <template #button>
            <NeAvatar :initials="initials(name)" size="sm" />
        </template>
        <template #menuHeader>
            <div class="space-y-1 px-4 py-2 text-sm">
                <div class="font-medium text-gray-900 dark:text-gray-50">
                    {{ name }}
                </div>
                <div class="text-tertiary-neutral">{{ email }}</div>
            </div>
            <hr class="my-1 border-gray-200 dark:border-gray-700" />
        </template>
    </NeDropdown>
</template>
