<script setup lang="ts">
import {
    NeCheckbox,
    NePasswordRequirements,
    NeTextInput,
    usePasswordRequirements,
} from '@nethesis/vue-components';
import { computed, ref } from 'vue';
import { useI18n } from 'vue-i18n';

export type ChangePasswordFields = {
    current_password: string;
    password: string;
    password_confirmation: string;
    revoke_other_sessions: boolean;
};

// shortcut: mirrors the production Password::defaults() in AppServiceProvider, share it as a prop if they start to differ
const minimumPasswordLength = 12;

defineProps<{
    id: string;
    errors: Partial<Record<keyof ChangePasswordFields, string>>;
    disabled?: boolean;
}>();

const fields = defineModel<ChangePasswordFields>('fields', { required: true });

// Emitted only once the new password meets the requirements and matches its confirmation.
const emit = defineEmits<{ submit: [] }>();

const { t } = useI18n();

const { requirements, isValid } = usePasswordRequirements(
    () => fields.value.password,
    {
        minLength: minimumPasswordLength,
        labels: () => ({
            minLength: t('change_password.rules.min_length', {
                length: minimumPasswordLength,
            }),
            uppercase: t('change_password.rules.uppercase'),
            lowercase: t('change_password.rules.lowercase'),
            number: t('change_password.rules.number'),
            specialCharacter: t('change_password.rules.special_character'),
        }),
    },
);

const isSubmitted = ref(false);

const isConfirmed = computed(
    () => fields.value.password === fields.value.password_confirmation,
);

function submit() {
    isSubmitted.value = true;

    if (isValid.value && isConfirmed.value) {
        emit('submit');
    }
}
</script>

<template>
    <!-- Enter in a field submits the form -->
    <form :id="id" class="flex flex-col gap-6" @submit.prevent="submit">
        <NeTextInput
            v-model="fields.current_password"
            :label="t('change_password.current_password')"
            :invalid-message="errors.current_password"
            :disabled="disabled"
            :show-password-label="t('login.show_password')"
            :hide-password-label="t('login.hide_password')"
            is-password
            autocomplete="current-password"
            autofocus
        />
        <div class="space-y-3">
            <NeTextInput
                v-model="fields.password"
                :label="t('change_password.new_password')"
                :invalid-message="
                    isSubmitted && !isValid
                        ? t('change_password.requirements_error')
                        : errors.password
                "
                :disabled="disabled"
                :show-password-label="t('login.show_password')"
                :hide-password-label="t('login.hide_password')"
                is-password
                autocomplete="new-password"
            />
            <NePasswordRequirements
                :requirements="requirements"
                :show-errors="isSubmitted"
                :met-label="t('change_password.requirement_met')"
                :unmet-label="t('change_password.requirement_unmet')"
            />
        </div>
        <NeTextInput
            v-model="fields.password_confirmation"
            :label="t('change_password.confirm_password')"
            :invalid-message="
                isSubmitted && isValid && !isConfirmed
                    ? t('change_password.mismatch_error')
                    : ''
            "
            :disabled="disabled"
            :show-password-label="t('login.show_password')"
            :hide-password-label="t('login.hide_password')"
            is-password
            autocomplete="new-password"
        />
        <NeCheckbox
            v-model="fields.revoke_other_sessions"
            :label="t('change_password.revoke_other_sessions')"
            :disabled="disabled"
        >
            <template #description>
                {{ t('change_password.revoke_other_sessions_description') }}
            </template>
        </NeCheckbox>
    </form>
</template>
