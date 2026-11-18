<script setup lang="ts">
import { NeModal, NeTextInput } from '@nethesis/vue-components';
import { useClipboard } from '@vueuse/core';
import { useI18n } from 'vue-i18n';

const props = defineProps<{
    visible: boolean;
    name: string;
    password: string;
}>();

const emit = defineEmits<{ close: [] }>();

const { t } = useI18n();

// legacy: falls back to execCommand where the Clipboard API isn't allowed, such as on plain http.
const { copy, copied } = useClipboard({ legacy: true });
</script>

<template>
    <NeModal
        :visible="visible"
        kind="success"
        :title="t('users.user_created')"
        :primary-label="
            copied ? t('users.password_copied') : t('users.copy_password')
        "
        :cancel-label="t('common.close')"
        :close-aria-label="t('common.close')"
        @primary-click="copy(props.password)"
        @close="emit('close')"
    >
        <p class="mb-5">
            {{ t('users.temporary_password_description', { name }) }}
        </p>
        <NeTextInput
            :model-value="password"
            :label="t('users.temporary_password')"
            readonly
        />
    </NeModal>
</template>
