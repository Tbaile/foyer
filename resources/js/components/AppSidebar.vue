<script setup lang="ts">
import { FontAwesomeIcon } from '@fortawesome/vue-fontawesome';
import { Link } from '@inertiajs/vue3';
import { useI18n } from 'vue-i18n';

import type { MenuItem } from '@/lib/menu';

const props = defineProps<{
    appName: string;
    items: MenuItem[];
    currentUrl: string;
}>();

const { t } = useI18n();

function isCurrent(item: MenuItem): boolean {
    return (
        props.currentUrl === item.url ||
        props.currentUrl.startsWith(`${item.url}/`) ||
        props.currentUrl.startsWith(`${item.url}?`)
    );
}
</script>

<template>
    <div class="flex h-full flex-col gap-6 p-4">
        <span class="flex h-8 items-center px-3 text-lg font-medium">
            {{ appName }}
        </span>
        <nav :aria-label="t('layout.main_menu')">
            <ul class="space-y-1">
                <li v-for="item in items" :key="item.url">
                    <Link
                        :href="item.url"
                        :aria-current="isCurrent(item) ? 'page' : undefined"
                        class="flex items-center gap-3 rounded-md px-3 py-2 text-sm text-gray-700 hover:bg-gray-100 hover:text-gray-900 focus-visible:ring-2 focus-visible:ring-primary-500 focus-visible:outline-hidden aria-[current=page]:bg-gray-100 aria-[current=page]:font-medium aria-[current=page]:text-gray-900 dark:text-gray-200 dark:hover:bg-gray-800 dark:hover:text-gray-50 dark:focus-visible:ring-primary-300 dark:aria-[current=page]:bg-gray-800 dark:aria-[current=page]:text-gray-50"
                    >
                        <FontAwesomeIcon
                            :icon="item.icon"
                            class="size-4"
                            aria-hidden="true"
                        />
                        {{ t(item.labelKey) }}
                    </Link>
                </li>
            </ul>
        </nav>
    </div>
</template>
