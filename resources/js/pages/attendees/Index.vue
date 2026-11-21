<script setup lang="ts">
import {
    faIdBadge,
    faMagnifyingGlass,
} from '@fortawesome/free-solid-svg-icons';
import { Head, router } from '@inertiajs/vue3';
import type { NeDropdownFilterV2Option } from '@nethesis/vue-components';
import {
    NeBadgeV2,
    NeButton,
    NeDropdownFilterV2,
    NeEmptyState,
    NeHeading,
    NePaginator,
    NeTable,
    NeTableBody,
    NeTableCell,
    NeTableHead,
    NeTableHeadCell,
    NeTableRow,
    NeTextInput,
} from '@nethesis/vue-components';
import { watchDebounced } from '@vueuse/core';
import { computed, ref } from 'vue';
import { useI18n } from 'vue-i18n';

import { index } from '@/routes/attendees';

type ListedAttendee = {
    id: number;
    first_name: string;
    last_name: string;
    email: string;
    company: string | null;
    is_sponsor: boolean;
    checked_in_at: string | null;
};

type Type = 'guest' | 'sponsor';
type Status = 'checked_in' | 'not_checked_in';

const props = defineProps<{
    // A Laravel paginator: only the fields the page reads.
    attendees: {
        data: ListedAttendee[];
        current_page: number;
        per_page: number;
        total: number;
    };
    filters: { search?: string; type?: Type; status?: Status };
}>();

const { t } = useI18n();

const typeOptions = computed<NeDropdownFilterV2Option[]>(() =>
    (['guest', 'sponsor'] as const).map((type) => ({
        id: type,
        label: t(`attendees.types.${type}`),
    })),
);
const statusOptions = computed<NeDropdownFilterV2Option[]>(() =>
    (['checked_in', 'not_checked_in'] as const).map((status) => ({
        id: status,
        label: t(`attendees.statuses.${status}`),
    })),
);

// The filters start from the query string, so a reload or a shared link keeps them.
const search = ref(props.filters.search ?? '');
const typeFilter = ref<NeDropdownFilterV2Option[]>(
    typeOptions.value.filter((option) => option.id === props.filters.type),
);
const statusFilter = ref<NeDropdownFilterV2Option[]>(
    statusOptions.value.filter((option) => option.id === props.filters.status),
);

// From the server, not the inputs: while a search loads, the rows still match the old filters.
const isFiltered = computed(() => Object.keys(props.filters).length > 0);

const isLoading = ref(false);

function load(page = 1, perPage = props.attendees.per_page) {
    router.get(
        index().url,
        {
            search: search.value || undefined,
            type: typeFilter.value[0]?.id,
            status: statusFilter.value[0]?.id,
            page: page > 1 ? page : undefined,
            per_page: perPage !== 25 ? perPage : undefined,
        },
        {
            preserveState: true,
            preserveScroll: true,
            replace: true,
            onStart: () => (isLoading.value = true),
            onFinish: () => (isLoading.value = false),
        },
    );
}

// Any change to the filters starts again from the first page.
watchDebounced(search, () => load(), { debounce: 300 });

function resetFilters() {
    search.value = '';
    typeFilter.value = [];
    statusFilter.value = [];
    load();
}
</script>

<template>
    <div>
        <Head :title="t('attendees.title')" />
        <NeHeading tag="h1" class="mb-2">{{ t('attendees.title') }}</NeHeading>
        <p class="mb-8 max-w-2xl text-tertiary-neutral">
            {{ t('attendees.description') }}
        </p>
        <div class="mb-6 flex flex-wrap items-center gap-4">
            <NeTextInput
                v-model="search"
                is-search
                :placeholder="t('attendees.filter')"
                :aria-label="t('attendees.filter')"
                :clear-search-label="t('attendees.clear_search')"
                class="max-w-48 @sm:max-w-sm"
            />
            <NeDropdownFilterV2
                v-model="typeFilter"
                kind="radio"
                :label="t('attendees.type')"
                :options="typeOptions"
                :clear-filter-label="t('attendees.clear_filter')"
                :open-menu-aria-label="t('attendees.open_filter')"
                :no-options-label="t('attendees.no_options')"
                :more-options-hidden-label="t('attendees.more_options_hidden')"
                :clear-search-label="t('attendees.clear_search')"
                :options-filter-placeholder="
                    t('attendees.options_filter_placeholder')
                "
                @update:model-value="load()"
            />
            <NeDropdownFilterV2
                v-model="statusFilter"
                kind="radio"
                :label="t('attendees.status')"
                :options="statusOptions"
                :clear-filter-label="t('attendees.clear_filter')"
                :open-menu-aria-label="t('attendees.open_filter')"
                :no-options-label="t('attendees.no_options')"
                :more-options-hidden-label="t('attendees.more_options_hidden')"
                :clear-search-label="t('attendees.clear_search')"
                :options-filter-placeholder="
                    t('attendees.options_filter_placeholder')
                "
                @update:model-value="load()"
            />
            <NeButton kind="tertiary" @click="resetFilters">
                {{ t('attendees.reset_filters') }}
            </NeButton>
        </div>

        <NeEmptyState
            v-if="attendees.total === 0 && !isFiltered"
            :icon="faIdBadge"
            :title="t('attendees.no_attendees')"
            class="bg-elevation-0"
        />
        <NeEmptyState
            v-else-if="attendees.total === 0"
            :icon="faMagnifyingGlass"
            :title="t('attendees.no_attendees_found')"
            :description="t('attendees.try_changing_filters')"
            class="bg-elevation-0"
        >
            <NeButton kind="tertiary" size="lg" @click="resetFilters">
                {{ t('attendees.reset_filters') }}
            </NeButton>
        </NeEmptyState>
        <NeTable
            v-else
            :aria-label="t('attendees.title')"
            card-breakpoint="md"
            :loading="isLoading"
        >
            <NeTableHead>
                <NeTableHeadCell>{{ t('attendees.name') }}</NeTableHeadCell>
                <NeTableHeadCell>{{ t('attendees.company') }}</NeTableHeadCell>
                <NeTableHeadCell>{{ t('attendees.email') }}</NeTableHeadCell>
                <NeTableHeadCell>{{ t('attendees.status') }}</NeTableHeadCell>
            </NeTableHead>
            <NeTableBody>
                <NeTableRow
                    v-for="attendee in attendees.data"
                    :key="attendee.id"
                >
                    <NeTableCell :data-label="t('attendees.name')">
                        <div class="flex flex-wrap items-center gap-2">
                            {{ attendee.first_name }} {{ attendee.last_name }}
                            <NeBadgeV2 v-if="attendee.is_sponsor" kind="indigo">
                                {{ t('attendees.types.sponsor') }}
                            </NeBadgeV2>
                        </div>
                    </NeTableCell>
                    <NeTableCell :data-label="t('attendees.company')">
                        {{ attendee.company ?? '-' }}
                    </NeTableCell>
                    <NeTableCell :data-label="t('attendees.email')">
                        <span class="break-all">{{ attendee.email }}</span>
                    </NeTableCell>
                    <NeTableCell :data-label="t('attendees.status')">
                        <NeBadgeV2
                            :kind="attendee.checked_in_at ? 'green' : 'gray'"
                        >
                            {{
                                t(
                                    `attendees.statuses.${attendee.checked_in_at ? 'checked_in' : 'not_checked_in'}`,
                                )
                            }}
                        </NeBadgeV2>
                    </NeTableCell>
                </NeTableRow>
            </NeTableBody>
            <template #paginator>
                <NePaginator
                    :current-page="attendees.current_page"
                    :total-rows="attendees.total"
                    :page-size="attendees.per_page"
                    :page-sizes="[10, 25, 50, 100]"
                    :previous-label="t('attendees.previous_page')"
                    :next-label="t('attendees.next_page')"
                    :nav-pagination-label="t('attendees.pagination')"
                    :range-of-total-label="t('attendees.range_of_total')"
                    :page-size-label="t('attendees.page_size')"
                    @select-page="load($event)"
                    @select-page-size="load(1, $event)"
                />
            </template>
        </NeTable>
    </div>
</template>
