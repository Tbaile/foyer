<script setup lang="ts">
import {
    faCircleArrowUp,
    faCirclePlus,
    faIdBadge,
    faMagnifyingGlass,
    faPenToSquare,
    faTrash,
} from '@fortawesome/free-solid-svg-icons';
import { FontAwesomeIcon } from '@fortawesome/vue-fontawesome';
import { Head, router, useForm, usePage } from '@inertiajs/vue3';
import type {
    NeDropdownFilterV2Option,
    NeDropdownItem,
} from '@nethesis/vue-components';
import {
    NeBadgeV2,
    NeButton,
    NeCheckbox,
    NeDropdown,
    NeDropdownFilterV2,
    NeEmptyState,
    NeFileInput,
    NeHeading,
    NeInlineNotification,
    NeModal,
    NePaginator,
    NeSpinner,
    NeTable,
    NeTableBody,
    NeTableCell,
    NeTableHead,
    NeTableHeadCell,
    NeTableRow,
    NeTextInput,
} from '@nethesis/vue-components';
import { useDebounceFn } from '@vueuse/core';
import type { ComputedRef, Ref } from 'vue';
import { computed, ref } from 'vue';
import { useI18n } from 'vue-i18n';

import AppDrawer from '@/components/AppDrawer.vue';
import { useUpdatingIndicator } from '@/composables/useUpdatingIndicator';
import { dropdownIcon } from '@/lib/dropdown';
import {
    destroy,
    importMethod,
    index,
    store,
    update,
} from '@/routes/attendees';
import type { ImportResult } from '@/types';

type ListedAttendee = {
    id: number;
    first_name: string;
    last_name: string;
    email: string;
    company: string | null;
    job_role: string | null;
    is_sponsor: boolean;
    allows_photos: boolean;
    allows_data_sharing: boolean;
    checked_in_at: string | null;
};

const props = defineProps<{
    // A Laravel paginator: only the fields the page reads.
    attendees: {
        data: ListedAttendee[];
        current_page: number;
        per_page: number;
        total: number;
    };
    filters: { search?: string; type?: string[]; status?: string[] };
}>();

const { t } = useI18n();

// What the signed in user may do comes from the server, through the shared permissions.
const permissions = usePage().props.auth.permissions;
const canEdit = permissions.includes('attendees.edit');
const canDelete = permissions.includes('attendees.delete');
const canImport = permissions.includes('attendees.import');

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
// They hold ids, so the labels of the selected options follow the language.
const search = ref(props.filters.search ?? '');
const types = ref(props.filters.type ?? []);
const statuses = ref(props.filters.status ?? []);

/**
 * The v-model of a dropdown filter: the options of the selected ids; a new selection reloads the list.
 */
function filterModel(
    ids: Ref<string[]>,
    options: ComputedRef<NeDropdownFilterV2Option[]>,
) {
    return computed({
        get: () =>
            options.value.filter((option) => ids.value.includes(option.id)),
        set: (selected: NeDropdownFilterV2Option[]) => {
            ids.value = selected.map((option) => option.id);
            load();
        },
    });
}
const typeFilter = filterModel(types, typeOptions);
const statusFilter = filterModel(statuses, statusOptions);

// From the server, not the inputs: while a search loads, the rows still match the old filters.
const isFiltered = computed(() => Object.keys(props.filters).length > 0);
const hasNoAttendees = computed(
    () => props.attendees.total === 0 && !isFiltered.value,
);

// The rows stay on screen while they reload, with "Updating…" if it takes a while.
const {
    isShown: isUpdating,
    start: startUpdating,
    stop: stopUpdating,
} = useUpdatingIndicator();

function load(page = 1, perPage = props.attendees.per_page) {
    router.get(
        index().url,
        {
            search: search.value || undefined,
            type: types.value.length ? types.value : undefined,
            status: statuses.value.length ? statuses.value : undefined,
            page: page > 1 ? page : undefined,
            per_page: perPage !== 25 ? perPage : undefined,
        },
        {
            preserveState: true,
            preserveScroll: true,
            replace: true,
            onStart: startUpdating,
            onFinish: stopUpdating,
        },
    );
}

// Any change to the filters starts again from the first page.
const loadAfterTyping = useDebounceFn(() => load(), 300);

function resetFilters() {
    search.value = '';
    types.value = [];
    statuses.value = [];
    load();
}

// The attendee being edited; null while adding one.
const editedAttendee = ref<ListedAttendee | null>(null);
const isDrawerShown = ref(false);

const form = useForm({
    first_name: '',
    last_name: '',
    email: '',
    company: '',
    job_role: '',
    is_sponsor: false,
    allows_photos: false,
    allows_data_sharing: false,
});

const isImportShown = ref(false);
const importForm = useForm<{ file: File | null }>({ file: null });
// Kept until the drawer opens again, so the admin can read which rows to fix.
const importResult = ref<ImportResult | null>(null);

function openImport() {
    importForm.reset();
    importForm.clearErrors();
    importResult.value = null;
    isImportShown.value = true;
}

function importFile() {
    importForm.post(importMethod().url, {
        preserveState: true,
        preserveScroll: true,
        onFlash: (flash) => (importResult.value = flash.importResult ?? null),
        onSuccess: () => importForm.reset(),
    });
}

function openDrawer(attendee: ListedAttendee | null) {
    editedAttendee.value = attendee;
    form.defaults({
        first_name: attendee?.first_name ?? '',
        last_name: attendee?.last_name ?? '',
        email: attendee?.email ?? '',
        company: attendee?.company ?? '',
        job_role: attendee?.job_role ?? '',
        is_sponsor: attendee?.is_sponsor ?? false,
        allows_photos: attendee?.allows_photos ?? false,
        allows_data_sharing: attendee?.allows_data_sharing ?? false,
    });
    form.reset();
    form.clearErrors();
    isDrawerShown.value = true;
}

function save() {
    const route = editedAttendee.value
        ? update(editedAttendee.value.id)
        : store();

    form.transform((data) => ({
        ...data,
        company: data.company || null,
        job_role: data.job_role || null,
    })).submit(route, {
        preserveState: true,
        preserveScroll: true,
        onSuccess: () => (isDrawerShown.value = false),
    });
}

// Kept after the modal closes, so its text doesn't empty during the closing animation.
const deletedAttendee = ref<ListedAttendee | null>(null);
const isDeleteModalShown = ref(false);
const isDeleting = ref(false);

function confirmDelete(attendee: ListedAttendee) {
    deletedAttendee.value = attendee;
    isDeleteModalShown.value = true;
}

function deleteAttendee() {
    if (!deletedAttendee.value) {
        return;
    }

    router.visit(destroy(deletedAttendee.value.id), {
        preserveState: true,
        preserveScroll: true,
        onStart: () => (isDeleting.value = true),
        onFinish: () => {
            isDeleting.value = false;
            isDeleteModalShown.value = false;
        },
    });
}

function rowActions(attendee: ListedAttendee): NeDropdownItem[] {
    return [
        {
            id: 'delete',
            label: t('attendees.delete'),
            icon: dropdownIcon(faTrash),
            danger: true,
            action: () => confirmDelete(attendee),
        },
    ];
}
</script>

<template>
    <div>
        <Head :title="t('attendees.title')" />
        <NeHeading tag="h1" class="mb-2">{{ t('attendees.title') }}</NeHeading>
        <div
            class="mb-8 grid gap-x-4 gap-y-2 @lg:grid-cols-[1fr_auto] @lg:items-center"
        >
            <p class="max-w-2xl text-tertiary-neutral">
                {{ t('attendees.description') }}
            </p>
            <!-- With no attendee yet, the buttons are only in the empty state, to keep one primary button. -->
            <div
                v-if="!hasNoAttendees"
                class="mt-2 flex flex-wrap gap-3 justify-self-start @lg:mt-0"
            >
                <NeButton
                    v-if="canImport"
                    kind="secondary"
                    size="lg"
                    @click="openImport"
                >
                    <template #prefix>
                        <FontAwesomeIcon
                            :icon="faCircleArrowUp"
                            aria-hidden="true"
                        />
                    </template>
                    {{ t('attendees.import') }}
                </NeButton>
                <NeButton
                    v-if="canEdit"
                    kind="primary"
                    size="lg"
                    @click="openDrawer(null)"
                >
                    <template #prefix>
                        <FontAwesomeIcon
                            :icon="faCirclePlus"
                            aria-hidden="true"
                        />
                    </template>
                    {{ t('attendees.add') }}
                </NeButton>
            </div>
        </div>
        <div class="mb-6 flex flex-wrap items-center gap-4">
            <NeTextInput
                v-model="search"
                is-search
                :placeholder="t('attendees.filter')"
                :aria-label="t('attendees.filter')"
                :clear-search-label="t('attendees.clear_search')"
                class="max-w-48 @sm:max-w-sm"
                @update:model-value="loadAfterTyping"
            />
            <NeDropdownFilterV2
                v-model="typeFilter"
                kind="checkbox"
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
            />
            <NeDropdownFilterV2
                v-model="statusFilter"
                kind="checkbox"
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
            />
            <NeButton kind="tertiary" @click="resetFilters">
                {{ t('attendees.reset_filters') }}
            </NeButton>
            <div
                v-if="isUpdating"
                class="flex items-center gap-2 text-tertiary-neutral"
                role="status"
            >
                <NeSpinner size="4" />
                {{ t('common.updating') }}
            </div>
        </div>

        <NeEmptyState
            v-if="hasNoAttendees"
            :icon="faIdBadge"
            :title="t('attendees.no_attendees')"
            class="bg-elevation-0"
        >
            <!-- Importing fills the list, so it's the primary action for whoever can do it. -->
            <div class="flex flex-wrap justify-center gap-3">
                <NeButton
                    v-if="canImport"
                    kind="primary"
                    size="lg"
                    @click="openImport"
                >
                    <template #prefix>
                        <FontAwesomeIcon
                            :icon="faCircleArrowUp"
                            aria-hidden="true"
                        />
                    </template>
                    {{ t('attendees.import') }}
                </NeButton>
                <NeButton
                    v-if="canEdit"
                    :kind="canImport ? 'secondary' : 'primary'"
                    size="lg"
                    @click="openDrawer(null)"
                >
                    <template #prefix>
                        <FontAwesomeIcon
                            :icon="faCirclePlus"
                            aria-hidden="true"
                        />
                    </template>
                    {{ t('attendees.add') }}
                </NeButton>
            </div>
        </NeEmptyState>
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
        <NeTable v-else :aria-label="t('attendees.title')" card-breakpoint="md">
            <NeTableHead>
                <NeTableHeadCell>{{ t('attendees.name') }}</NeTableHeadCell>
                <NeTableHeadCell>{{ t('attendees.company') }}</NeTableHeadCell>
                <NeTableHeadCell>{{ t('attendees.email') }}</NeTableHeadCell>
                <NeTableHeadCell>{{ t('attendees.status') }}</NeTableHeadCell>
                <NeTableHeadCell v-if="canEdit">
                    <!-- no header for actions -->
                </NeTableHeadCell>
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
                    <NeTableCell
                        v-if="canEdit"
                        :data-label="t('attendees.actions')"
                    >
                        <div class="-ml-2.5 flex gap-2 md:ml-0 md:justify-end">
                            <NeButton
                                kind="tertiary"
                                @click="openDrawer(attendee)"
                            >
                                <template #prefix>
                                    <FontAwesomeIcon
                                        :icon="faPenToSquare"
                                        class="h-4 w-4"
                                        aria-hidden="true"
                                    />
                                </template>
                                {{ t('attendees.edit') }}
                            </NeButton>
                            <NeDropdown
                                v-if="canDelete"
                                :items="rowActions(attendee)"
                                align-to-right
                                :open-menu-aria-label="t('attendees.open_menu')"
                            />
                        </div>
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

        <AppDrawer
            :is-shown="isDrawerShown"
            :title="
                editedAttendee
                    ? t('attendees.edit_attendee')
                    : t('attendees.add')
            "
            @close="isDrawerShown = false"
        >
            <!-- Enter in a field submits the form -->
            <form id="attendee-form" @submit.prevent="save">
                <div class="space-y-6">
                    <NeTextInput
                        v-model="form.first_name"
                        :label="t('attendees.first_name')"
                        :invalid-message="form.errors.first_name"
                        :disabled="form.processing"
                        autocomplete="off"
                    />
                    <NeTextInput
                        v-model="form.last_name"
                        :label="t('attendees.last_name')"
                        :invalid-message="form.errors.last_name"
                        :disabled="form.processing"
                        autocomplete="off"
                    />
                    <NeTextInput
                        v-model="form.email"
                        :label="t('attendees.email')"
                        :placeholder="t('attendees.email_placeholder')"
                        :invalid-message="form.errors.email"
                        :disabled="form.processing"
                        type="email"
                        autocomplete="off"
                    />
                    <NeTextInput
                        v-model="form.company"
                        :label="t('attendees.company')"
                        :invalid-message="form.errors.company"
                        :disabled="form.processing"
                        optional
                        :optional-label="t('attendees.optional')"
                        autocomplete="off"
                    />
                    <NeTextInput
                        v-model="form.job_role"
                        :label="t('attendees.job_role')"
                        :invalid-message="form.errors.job_role"
                        :disabled="form.processing"
                        optional
                        :optional-label="t('attendees.optional')"
                        autocomplete="off"
                    />
                    <NeCheckbox
                        v-model="form.is_sponsor"
                        :label="t('attendees.is_sponsor')"
                        :disabled="form.processing"
                    />
                    <NeCheckbox
                        v-model="form.allows_photos"
                        :label="t('attendees.allows_photos')"
                        :disabled="form.processing"
                    />
                    <NeCheckbox
                        v-model="form.allows_data_sharing"
                        :label="t('attendees.allows_data_sharing')"
                        :disabled="form.processing"
                    />
                </div>
            </form>
            <template #footer>
                <NeButton
                    kind="tertiary"
                    size="lg"
                    :disabled="form.processing"
                    @click="isDrawerShown = false"
                >
                    {{ t('common.cancel') }}
                </NeButton>
                <NeButton
                    type="submit"
                    form="attendee-form"
                    kind="primary"
                    size="lg"
                    :disabled="form.processing"
                    :loading="form.processing"
                >
                    {{
                        editedAttendee
                            ? t('attendees.save')
                            : t('attendees.add')
                    }}
                </NeButton>
            </template>
        </AppDrawer>

        <NeModal
            :visible="isDeleteModalShown"
            kind="warning"
            :title="t('attendees.delete_attendee')"
            :primary-label="t('attendees.delete')"
            primary-button-kind="danger"
            :primary-button-loading="isDeleting"
            :primary-button-disabled="isDeleting"
            :cancel-label="t('common.cancel')"
            :close-aria-label="t('common.close')"
            @primary-click="deleteAttendee"
            @close="isDeleteModalShown = false"
        >
            <p>
                {{
                    t('attendees.delete_description', {
                        name: `${deletedAttendee?.first_name} ${deletedAttendee?.last_name}`,
                    })
                }}
            </p>
        </NeModal>

        <AppDrawer
            :is-shown="isImportShown"
            :title="t('attendees.import')"
            @close="isImportShown = false"
        >
            <form
                id="import-form"
                class="space-y-6"
                @submit.prevent="importFile"
            >
                <p class="text-tertiary-neutral">
                    {{ t('attendees.import_description') }}
                </p>
                <NeFileInput
                    v-model="importForm.file"
                    :label="t('attendees.import_file')"
                    :helper-text="t('attendees.import_columns')"
                    :dropzone-label="t('attendees.import_dropzone')"
                    accept=".csv,text/csv"
                    :invalid-message="importForm.errors.file"
                    :show-progress="importForm.processing"
                    :progress="importForm.progress?.percentage ?? 0"
                />
                <template v-if="importResult">
                    <NeInlineNotification
                        kind="success"
                        :title="t('attendees.import_done')"
                        :description="
                            t('attendees.import_summary', importResult)
                        "
                    />
                    <div v-if="importResult.errors.length > 0">
                        <NeInlineNotification
                            kind="warning"
                            :title="
                                t(
                                    'attendees.import_errors',
                                    importResult.errors.length,
                                )
                            "
                            :description="
                                t('attendees.import_errors_description')
                            "
                        />
                        <ul class="mt-3 space-y-1 text-sm">
                            <li
                                v-for="error in importResult.errors"
                                :key="error.row"
                            >
                                {{
                                    t('attendees.import_error_row', {
                                        row: error.row,
                                        message: error.message,
                                    })
                                }}
                            </li>
                        </ul>
                    </div>
                </template>
            </form>
            <template #footer>
                <NeButton
                    kind="tertiary"
                    size="lg"
                    :disabled="importForm.processing"
                    @click="isImportShown = false"
                >
                    {{ importResult ? t('common.close') : t('common.cancel') }}
                </NeButton>
                <NeButton
                    type="submit"
                    form="import-form"
                    kind="primary"
                    size="lg"
                    :disabled="importForm.processing || !importForm.file"
                    :loading="importForm.processing"
                >
                    {{ t('attendees.import') }}
                </NeButton>
            </template>
        </AppDrawer>
    </div>
</template>
