<script setup lang="ts">
import { faArrowRightFromBracket } from '@fortawesome/free-solid-svg-icons';
import { FontAwesomeIcon } from '@fortawesome/vue-fontawesome';
import { Head, useForm } from '@inertiajs/vue3';
import { NeButton, NeHeading } from '@nethesis/vue-components';
import { useI18n } from 'vue-i18n';

import ChangePasswordForm from '@/components/ChangePasswordForm.vue';
import { logout } from '@/routes';
import { update } from '@/routes/password';

const { t } = useI18n();

const form = useForm({
    current_password: '',
    password: '',
    password_confirmation: '',
    revoke_other_sessions: false,
});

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
            <ChangePasswordForm
                id="change-password-form"
                v-model:fields="form"
                class="mt-6"
                :errors="form.errors"
                @submit="
                    form.submit(update(), { onFinish: () => form.reset() })
                "
            />
            <NeButton
                type="submit"
                form="change-password-form"
                kind="primary"
                size="lg"
                class="mt-6 w-full"
                :loading="form.processing"
                :disabled="form.processing"
            >
                {{ t('change_password.submit') }}
            </NeButton>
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
