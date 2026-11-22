<script setup lang="ts">
import {
    faArrowLeft,
    faCircleCheck,
    faCirclePlus,
} from '@fortawesome/free-solid-svg-icons';
import { FontAwesomeIcon } from '@fortawesome/vue-fontawesome';
import { Head, router, useForm, usePage } from '@inertiajs/vue3';
import {
    NeButton,
    NeHeading,
    NeInlineNotification,
    NeSpinner,
} from '@nethesis/vue-components';
import { useDebounceFn, useTimeoutFn } from '@vueuse/core';
import { ref } from 'vue';
import { useI18n } from 'vue-i18n';

import AppDrawer from '@/components/AppDrawer.vue';
import AttendeeForm from '@/components/AttendeeForm.vue';
import type { CheckInResult } from '@/components/CheckInSearch.vue';
import CheckInSearch from '@/components/CheckInSearch.vue';
import { useUpdatingIndicator } from '@/composables/useUpdatingIndicator';
import { dashboard } from '@/routes';
import { destroy, index, store } from '@/routes/check-in';
import { store as storeWalkIn } from '@/routes/check-in/walk-ins';

const props = defineProps<{
    search: string;
    results: CheckInResult[];
    checkedInCount: number;
    attendeeCount: number;
}>();

const { t } = useI18n();

const term = ref(props.search);
const searchField = ref<InstanceType<typeof CheckInSearch>>();
const busyId = ref<number | null>(null);
// Set when another desk checked the attendee in first.
const conflict = ref<string | null>(null);

const {
    isShown: isUpdating,
    start: startUpdating,
    stop: stopUpdating,
} = useUpdatingIndicator();

function load() {
    router.get(
        index().url,
        { search: term.value.trim() || undefined },
        {
            preserveState: true,
            preserveScroll: true,
            replace: true,
            onStart: startUpdating,
            onFinish: stopUpdating,
        },
    );
}

const loadAfterTyping = useDebounceFn(load, 200);

function onType() {
    conflict.value = null;
    loadAfterTyping();
}

type CheckedIn = Pick<CheckInResult, 'id' | 'first_name' | 'last_name'>;

// The last check-in, offered for undo for a few seconds.
const lastCheckedIn = ref<CheckedIn | null>(null);
const undoTimer = useTimeoutFn(() => (lastCheckedIn.value = null), 10_000, {
    immediate: false,
});

function checkIn(attendee: CheckInResult) {
    conflict.value = null;
    busyId.value = attendee.id;

    // The server sends the desk back to an empty search, ready for the next person.
    router.visit(store(attendee.id), {
        preserveState: true,
        preserveScroll: true,
        onSuccess: () => {
            term.value = '';
            lastCheckedIn.value = attendee;
            undoTimer.start();
        },
        onError: (errors) => (conflict.value = errors.check_in ?? null),
        onFinish: () => {
            busyId.value = null;
            searchField.value?.focus();
        },
    });
}

function undo(attendee: CheckedIn) {
    busyId.value = attendee.id;

    router.visit(destroy(attendee.id), {
        preserveState: true,
        preserveScroll: true,
        onSuccess: () => {
            if (lastCheckedIn.value?.id === attendee.id) {
                lastCheckedIn.value = null;
                undoTimer.stop();
            }
        },
        onFinish: () => {
            busyId.value = null;
            searchField.value?.focus();
        },
    });
}

// Someone not in the Eventbrite export: added from the desk and checked in at once.
const canAddWalkIn =
    usePage().props.auth.permissions.includes('attendees.edit');
const isWalkInShown = ref(false);
const walkInForm = useForm({
    first_name: '',
    last_name: '',
    email: '',
    company: '',
    job_role: '',
    is_sponsor: false,
    allows_photos: false,
    allows_data_sharing: false,
});

const capitalize = (word: string) =>
    word.charAt(0).toLocaleUpperCase() + word.slice(1);

function openWalkIn() {
    // The desk searches by surname first, so the first word typed is the surname.
    const [lastName = '', ...firstNames] = term.value.trim().split(/\s+/);
    walkInForm.reset();
    walkInForm.clearErrors();
    walkInForm.last_name = capitalize(lastName);
    walkInForm.first_name = firstNames.map(capitalize).join(' ');
    isWalkInShown.value = true;
}

function addWalkIn() {
    walkInForm
        .transform((data) => ({
            ...data,
            company: data.company || null,
            job_role: data.job_role || null,
        }))
        .post(storeWalkIn().url, {
            preserveState: true,
            preserveScroll: true,
            onFlash: (flash) => {
                if (flash.checkedIn) {
                    lastCheckedIn.value = flash.checkedIn;
                    undoTimer.start();
                }
            },
            onSuccess: () => {
                isWalkInShown.value = false;
                term.value = '';
            },
        });
}
</script>

<template>
    <div class="@container min-h-screen bg-elevation-1">
        <Head :title="t('check_in.title')" />
        <header
            class="flex flex-wrap items-center justify-between gap-4 border-b border-gray-200 bg-elevation-0 px-6 py-4 dark:border-gray-800"
        >
            <NeHeading tag="h1">{{ t('check_in.title') }}</NeHeading>
            <div class="flex items-center gap-6">
                <div
                    v-if="isUpdating"
                    class="flex items-center gap-2 text-tertiary-neutral"
                    role="status"
                >
                    <NeSpinner size="4" />
                    {{ t('common.updating') }}
                </div>
                <p class="text-tertiary-neutral">
                    {{
                        t('check_in.count', {
                            count: checkedInCount,
                            total: attendeeCount,
                        })
                    }}
                </p>
                <NeButton
                    v-if="canAddWalkIn"
                    kind="secondary"
                    @click="openWalkIn"
                >
                    <template #prefix>
                        <FontAwesomeIcon
                            :icon="faCirclePlus"
                            aria-hidden="true"
                        />
                    </template>
                    {{ t('check_in.add_walk_in') }}
                </NeButton>
                <NeButton kind="tertiary" @click="router.visit(dashboard())">
                    <template #prefix>
                        <FontAwesomeIcon
                            :icon="faArrowLeft"
                            aria-hidden="true"
                        />
                    </template>
                    {{ t('check_in.exit') }}
                </NeButton>
            </div>
        </header>

        <main class="mx-auto max-w-6xl px-4 py-10 @sm:px-6">
            <NeInlineNotification
                v-if="conflict"
                kind="warning"
                :title="t('check_in.already_checked_in')"
                :description="conflict"
                class="mb-6"
            />
            <CheckInSearch
                ref="searchField"
                v-model="term"
                :results="results"
                :busy-id="busyId"
                :can-add-walk-in="canAddWalkIn"
                @update:model-value="onType"
                @add-walk-in="openWalkIn"
                @check-in="checkIn"
                @undo="undo"
            />
        </main>

        <div
            v-if="lastCheckedIn"
            role="status"
            class="fixed inset-x-4 bottom-6 mx-auto flex max-w-xl items-center gap-4 rounded-lg bg-elevation-0 px-5 py-3 shadow-lg ring-1 ring-gray-200 dark:ring-gray-800"
        >
            <FontAwesomeIcon
                :icon="faCircleCheck"
                class="h-5 w-5 shrink-0 text-green-700 dark:text-green-500"
                aria-hidden="true"
            />
            <p class="grow">
                {{
                    t('check_in.checked_in', {
                        name: `${lastCheckedIn.first_name} ${lastCheckedIn.last_name}`,
                    })
                }}
            </p>
            <NeButton
                kind="tertiary"
                :disabled="busyId !== null"
                @click="undo(lastCheckedIn)"
            >
                {{ t('check_in.undo') }}
            </NeButton>
        </div>

        <AppDrawer
            :is-shown="isWalkInShown"
            :title="t('check_in.add_walk_in')"
            @close="isWalkInShown = false"
            @closed="searchField?.focus()"
        >
            <p class="mb-6 text-tertiary-neutral">
                {{ t('check_in.walk_in_description') }}
            </p>
            <AttendeeForm
                id="walk-in-form"
                v-model:fields="walkInForm"
                :errors="walkInForm.errors"
                :disabled="walkInForm.processing"
                @submit="addWalkIn"
            />
            <template #footer>
                <NeButton
                    kind="tertiary"
                    size="lg"
                    :disabled="walkInForm.processing"
                    @click="isWalkInShown = false"
                >
                    {{ t('common.cancel') }}
                </NeButton>
                <NeButton
                    type="submit"
                    form="walk-in-form"
                    kind="primary"
                    size="lg"
                    :disabled="walkInForm.processing"
                    :loading="walkInForm.processing"
                >
                    {{ t('check_in.add_and_check_in') }}
                </NeButton>
            </template>
        </AppDrawer>
    </div>
</template>
