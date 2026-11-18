<script setup lang="ts">
import { Head, usePage } from '@inertiajs/vue3';
import { NeCard, NeHeading } from '@nethesis/vue-components';
import { useI18n } from 'vue-i18n';

const { t } = useI18n();

const page = usePage();
</script>

<template>
    <div class="flex flex-col gap-6">
        <Head :title="t('dashboard.title')" />
        <NeHeading tag="h1">{{ t('dashboard.title') }}</NeHeading>
        <NeCard :title="t('dashboard.account')">
            <p class="font-medium">{{ page.props.auth.user.name }}</p>
            <p class="text-sm text-tertiary-neutral">
                {{ page.props.auth.user.email }}
            </p>
        </NeCard>
    </div>
</template>
