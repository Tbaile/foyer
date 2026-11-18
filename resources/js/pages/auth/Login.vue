<script setup lang="ts">
import { Head, useForm, usePage } from '@inertiajs/vue3';
import {
    NeButton,
    NeHeading,
    NeInlineNotification,
    NeTextInput,
} from '@nethesis/vue-components';
import { useI18n } from 'vue-i18n';

import { store } from '@/routes/login';

const { t } = useI18n();

const page = usePage();

const form = useForm({
    email: '',
    password: '',
});

function signIn() {
    form.submit(store(), {
        onFinish: () => form.reset('password'),
    });
}
</script>

<template>
    <div
        class="flex min-h-screen items-center justify-center bg-elevation-1 px-4 py-12"
    >
        <Head :title="t('login.title')" />
        <main
            class="w-full max-w-md rounded-lg bg-elevation-0 p-6 shadow-sm sm:p-8"
        >
            <NeHeading tag="h1">{{ t('login.title') }}</NeHeading>
            <p class="mt-2 text-sm text-tertiary-neutral">
                {{ t('login.description') }}
            </p>
            <form class="mt-6 flex flex-col gap-6" @submit.prevent="signIn">
                <NeInlineNotification
                    v-if="page.props.errors.credentials"
                    kind="error"
                    :title="t('login.error_title')"
                    :description="page.props.errors.credentials"
                />
                <NeTextInput
                    v-model="form.email"
                    :label="t('login.email')"
                    :placeholder="t('login.email_placeholder')"
                    :invalid-message="form.errors.email"
                    type="email"
                    autocomplete="email"
                    autofocus
                />
                <NeTextInput
                    v-model="form.password"
                    :label="t('login.password')"
                    :invalid-message="form.errors.password"
                    :show-password-label="t('login.show_password')"
                    :hide-password-label="t('login.hide_password')"
                    is-password
                    autocomplete="current-password"
                />
                <NeButton
                    type="submit"
                    kind="primary"
                    size="lg"
                    class="w-full"
                    :loading="form.processing"
                    :disabled="form.processing"
                >
                    {{ t('login.sign_in') }}
                </NeButton>
            </form>
        </main>
    </div>
</template>
