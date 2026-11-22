<script setup lang="ts">
import { computed } from 'vue';

import { highlightMatches } from '@/lib/highlight';

const props = defineProps<{ text: string; search: string }>();

const parts = computed(() => highlightMatches(props.text, props.search));
</script>

<template>
    <span
        ><span
            v-for="(part, index) in parts"
            :key="index"
            :class="
                part.isMatch &&
                'text-primary-700 underline decoration-2 underline-offset-4 dark:text-primary-300'
            "
            >{{ part.text }}</span
        ></span
    >
</template>
