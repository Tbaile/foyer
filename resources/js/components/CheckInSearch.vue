<script setup lang="ts">
import { faMagnifyingGlass } from '@fortawesome/free-solid-svg-icons';
import { FontAwesomeIcon } from '@fortawesome/vue-fontawesome';
import { NeBadgeV2, NeButton, NeEmptyState } from '@nethesis/vue-components';
import { computed, ref, useId, watch } from 'vue';
import { useI18n } from 'vue-i18n';

import HighlightedText from '@/components/HighlightedText.vue';

export type CheckInResult = {
    id: number;
    first_name: string;
    last_name: string;
    company: string | null;
    checked_in_at: string | null;
    checked_in_by: string | null;
};

const search = defineModel<string>({ required: true });

const props = defineProps<{
    results: CheckInResult[];
    /** The attendee whose check-in or undo is on its way to the server. */
    busyId: number | null;
    /** Offer to add a walk-in when no one matches. */
    canAddWalkIn?: boolean;
}>();

const emit = defineEmits<{
    checkIn: [attendee: CheckInResult];
    undo: [attendee: CheckInResult];
    addWalkIn: [];
}>();

const { t, d } = useI18n();

const hintId = useId();
const input = ref<HTMLInputElement>();
defineExpose({ focus: () => input.value?.focus() });

// The row Enter acts on: the first one still to check in, until the arrows move it.
const firstToCheckIn = () =>
    Math.max(
        props.results.findIndex((attendee) => !attendee.checked_in_at),
        0,
    );
const highlighted = ref(firstToCheckIn());
watch(
    () => props.results,
    () => (highlighted.value = firstToCheckIn()),
);

const isTooShort = computed(() => search.value.trim().length < 2);

// An undo takes two presses: the first turns the row's button into a red Confirm undo.
const armedId = ref<number | null>(null);
watch([search, () => props.results], () => (armedId.value = null));

function pressUndo(attendee: CheckInResult, index: number) {
    if (armedId.value === attendee.id) {
        armedId.value = null;
        emit('undo', attendee);
    } else {
        highlighted.value = index;
        armedId.value = attendee.id;
    }
}

function moveHighlight(index: number) {
    highlighted.value = index;
    armedId.value = null;
}

function onKeydown(event: KeyboardEvent) {
    const last = props.results.length - 1;

    if (event.key === 'ArrowDown') {
        event.preventDefault();
        moveHighlight(Math.min(highlighted.value + 1, last));
    } else if (event.key === 'ArrowUp') {
        event.preventDefault();
        moveHighlight(Math.max(highlighted.value - 1, 0));
    } else if (event.key === 'Enter' && (event.ctrlKey || event.metaKey)) {
        // Ctrl+Enter (⌘+Enter on a Mac): the typed name isn't in the list, add it as a walk-in.
        event.preventDefault();
        if (props.canAddWalkIn) {
            emit('addWalkIn');
        }
    } else if (event.key === 'Enter') {
        event.preventDefault();
        const attendee = props.results[highlighted.value];
        if (!attendee || props.busyId !== null) {
            return;
        }
        // Someone already in is never checked in twice: Enter offers to undo, and a second Enter confirms.
        if (attendee.checked_in_at) {
            pressUndo(attendee, highlighted.value);
        } else {
            emit('checkIn', attendee);
        }
    } else if (event.key === 'Escape') {
        search.value = '';
    }
}
</script>

<template>
    <div>
        <!-- Custom input: NeTextInput has no size for a full-screen search, so this copies its ring and colors at a larger scale. -->
        <div class="relative">
            <FontAwesomeIcon
                :icon="faMagnifyingGlass"
                class="pointer-events-none absolute top-1/2 left-6 h-6 w-6 -translate-y-1/2 text-gray-400 dark:text-gray-500"
                aria-hidden="true"
            />
            <input
                ref="input"
                v-model="search"
                v-focus
                type="search"
                autocomplete="off"
                spellcheck="false"
                :aria-label="t('check_in.search_label')"
                :aria-describedby="hintId"
                :placeholder="t('check_in.search_placeholder')"
                class="block w-full rounded-lg border-0 bg-white py-5 pr-6 pl-16 text-3xl text-gray-900 shadow-sm ring-1 ring-gray-300 outline-hidden ring-inset placeholder:text-gray-400 focus:ring-2 focus:ring-primary-500 focus:ring-inset @lg:text-4xl dark:bg-gray-950 dark:text-gray-50 dark:ring-gray-600 dark:placeholder:text-gray-500 dark:focus:ring-primary-300"
                @keydown="onKeydown"
            />
        </div>
        <p :id="hintId" class="mt-3 text-sm text-tertiary-neutral">
            {{
                isTooShort
                    ? t('check_in.type_more')
                    : t('check_in.keyboard_hint')
            }}
            <template v-if="canAddWalkIn && !isTooShort">
                {{ t('check_in.walk_in_shortcut') }}
            </template>
        </p>

        <NeEmptyState
            v-if="!isTooShort && results.length === 0"
            :icon="faMagnifyingGlass"
            :title="t('check_in.no_results')"
            :description="t('check_in.no_results_description')"
            class="mt-8 bg-elevation-0"
        >
            <NeButton
                v-if="canAddWalkIn"
                kind="secondary"
                size="lg"
                @click="emit('addWalkIn')"
            >
                {{ t('check_in.add_walk_in') }}
            </NeButton>
        </NeEmptyState>

        <ul v-else class="mt-8 space-y-3">
            <li
                v-for="(attendee, index) in results"
                :key="attendee.id"
                :aria-current="index === highlighted"
                class="flex flex-wrap items-center gap-x-6 gap-y-3 rounded-lg bg-elevation-0 px-6 py-4 ring-inset"
                :class="
                    index === highlighted
                        ? 'ring-2 ring-primary-500 dark:ring-primary-300'
                        : 'ring-1 ring-gray-200 dark:ring-gray-800'
                "
            >
                <div class="min-w-0 grow">
                    <p class="text-2xl">
                        <!-- The surname first, as staff ask for it at the door -->
                        <span class="font-medium">
                            <HighlightedText
                                :text="attendee.last_name"
                                :search="search"
                            />
                        </span>
                        {{ ' ' }}
                        <HighlightedText
                            :text="attendee.first_name"
                            :search="search"
                        />
                    </p>
                    <p
                        v-if="attendee.company"
                        class="mt-1 text-tertiary-neutral"
                    >
                        <HighlightedText
                            :text="attendee.company"
                            :search="search"
                        />
                    </p>
                </div>

                <template v-if="attendee.checked_in_at">
                    <NeBadgeV2 kind="green">
                        {{
                            t('check_in.checked_in_at', {
                                time: d(attendee.checked_in_at, 'time'),
                                name: attendee.checked_in_by ?? '',
                            })
                        }}
                    </NeBadgeV2>
                    <NeButton
                        :kind="armedId === attendee.id ? 'danger' : 'tertiary'"
                        :disabled="busyId !== null"
                        :loading="busyId === attendee.id"
                        @click="pressUndo(attendee, index)"
                    >
                        {{
                            armedId === attendee.id
                                ? t('check_in.confirm_undo')
                                : t('check_in.undo_check_in')
                        }}
                    </NeButton>
                </template>
                <!-- Only the row Enter acts on is primary, so the page keeps one primary button. -->
                <NeButton
                    v-else
                    :kind="index === highlighted ? 'primary' : 'secondary'"
                    size="lg"
                    :disabled="busyId !== null"
                    :loading="busyId === attendee.id"
                    @click="emit('checkIn', attendee)"
                >
                    {{ t('check_in.check_in') }}
                </NeButton>
            </li>
        </ul>
    </div>
</template>
