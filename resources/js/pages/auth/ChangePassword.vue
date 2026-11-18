<script setup lang="ts">
import { faArrowRightFromBracket } from '@fortawesome/free-solid-svg-icons';
import { FontAwesomeIcon } from '@fortawesome/vue-fontawesome';
import { Head, useForm } from '@inertiajs/vue3';
import {
    NeButton,
    NeHeading,
    NePasswordRequirements,
    NeTextInput,
    usePasswordRequirements,
} from '@nethesis/vue-components';
import { computed, ref } from 'vue';
import { useI18n } from 'vue-i18n';

import { logout } from '@/routes';
import { update } from '@/routes/password';

// shortcut: mirrors the production Password::defaults() in AppServiceProvider, share it as a prop if they start to differ
const minimumPasswordLength = 12;

const { t } = useI18n();

const form = useForm({
    current_password: '',
    password: '',
    password_confirmation: '',
});

const { requirements, isValid } = usePasswordRequirements(() => form.password, {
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
});

const isSubmitted = ref(false);

const passwordError = computed(() => {
    if (isSubmitted.value && !isValid.value) {
        return t('change_password.requirements_error');
    }

    return form.errors.password;
});

const confirmationError = computed(() =>
    isSubmitted.value &&
    isValid.value &&
    form.password !== form.password_confirmation
        ? t('change_password.mismatch_error')
        : '',
);

function changePassword() {
    isSubmitted.value = true;

    if (!isValid.value || form.password !== form.password_confirmation) {
        return;
    }

    form.submit(update(), {
        onFinish: () => form.reset(),
    });
}

const signOutForm = useForm({});
</script>

<template>
    <div
        class="flex min-h-screen items-center justify-center bg-elevation-1 px-4 py-12"
    >
        <Head :title="t('change_password.title')" />
        <main
            class="w-full max-w-md rounded-lg bg-elevation-0 p-6 shadow-sm sm:p-8"
        >
            <NeHeading tag="h1">{{ t('change_password.title') }}</NeHeading>
            <p class="mt-2 text-sm text-tertiary-neutral">
                {{ t('change_password.description') }}
            </p>
            <form
                class="mt-6 flex flex-col gap-6"
                @submit.prevent="changePassword"
            >
                <NeTextInput
                    v-model="form.current_password"
                    :label="t('change_password.current_password')"
                    :invalid-message="form.errors.current_password"
                    :show-password-label="t('login.show_password')"
                    :hide-password-label="t('login.hide_password')"
                    is-password
                    autocomplete="current-password"
                    autofocus
                />
                <div class="space-y-3">
                    <NeTextInput
                        v-model="form.password"
                        :label="t('change_password.new_password')"
                        :invalid-message="passwordError"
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
                    v-model="form.password_confirmation"
                    :label="t('change_password.confirm_password')"
                    :invalid-message="confirmationError"
                    :show-password-label="t('login.show_password')"
                    :hide-password-label="t('login.hide_password')"
                    is-password
                    autocomplete="new-password"
                />
                <NeButton
                    type="submit"
                    kind="primary"
                    size="lg"
                    class="w-full"
                    :loading="form.processing"
                    :disabled="form.processing"
                >
                    {{ t('change_password.submit') }}
                </NeButton>
            </form>
            <NeButton
                kind="tertiary"
                class="mt-4 w-full"
                :loading="signOutForm.processing"
                :disabled="signOutForm.processing"
                @click="signOutForm.submit(logout())"
            >
                <template #prefix>
                    <FontAwesomeIcon
                        :icon="faArrowRightFromBracket"
                        aria-hidden="true"
                    />
                </template>
                {{ t('layout.sign_out') }}
            </NeButton>
        </main>
    </div>
</template>
