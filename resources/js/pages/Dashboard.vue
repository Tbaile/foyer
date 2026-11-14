<script setup lang="ts">
import { faArrowRightFromBracket } from '@fortawesome/free-solid-svg-icons';
import { FontAwesomeIcon } from '@fortawesome/vue-fontawesome';
import { Head, useForm, usePage } from '@inertiajs/vue3';
import { NeButton, NeCard, NeHeading } from '@nethesis/vue-components';
import { useI18n } from 'vue-i18n';
import { logout } from '@/routes';

const { t } = useI18n();

const page = usePage();

const signOutForm = useForm({});

function signOut() {
    signOutForm.submit(logout());
}
</script>

<template>
    <div class="min-h-screen bg-elevation-1 px-4 py-8 sm:px-6 lg:px-8">
        <Head :title="t('dashboard.title')" />
        <main class="mx-auto flex max-w-5xl flex-col gap-6">
            <div class="flex items-center justify-between gap-4">
                <NeHeading tag="h1">{{ t('dashboard.title') }}</NeHeading>
                <NeButton
                    kind="secondary"
                    :loading="signOutForm.processing"
                    :disabled="signOutForm.processing"
                    @click="signOut"
                >
                    <template #prefix>
                        <FontAwesomeIcon
                            :icon="faArrowRightFromBracket"
                            aria-hidden="true"
                        />
                    </template>
                    {{ t('dashboard.sign_out') }}
                </NeButton>
            </div>
            <NeCard :title="t('dashboard.account')">
                <p class="font-medium">{{ page.props.auth.user.name }}</p>
                <p class="text-sm text-tertiary-neutral">
                    {{ page.props.auth.user.email }}
                </p>
            </NeCard>
        </main>
    </div>
</template>
