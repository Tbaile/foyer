<script setup lang="ts">
import {
    faCirclePlus,
    faPenToSquare,
    faTrash,
} from '@fortawesome/free-solid-svg-icons';
import { FontAwesomeIcon } from '@fortawesome/vue-fontawesome';
import { Head, router, useForm, usePage } from '@inertiajs/vue3';
import type { NeDropdownItem } from '@nethesis/vue-components';
import {
    NeBadgeV2,
    NeButton,
    NeDropdown,
    NeHeading,
    NeModal,
    NeRadioSelection,
    NeTable,
    NeTableBody,
    NeTableCell,
    NeTableHead,
    NeTableHeadCell,
    NeTableRow,
    NeTextInput,
} from '@nethesis/vue-components';
import { computed, ref } from 'vue';
import { useI18n } from 'vue-i18n';

import AppDrawer from '@/components/AppDrawer.vue';
import TemporaryPasswordModal from '@/components/TemporaryPasswordModal.vue';
import { dropdownIcon } from '@/lib/dropdown';
import { destroy, store, update } from '@/routes/users';
import type { Role, User } from '@/types';

type ListedUser = Pick<User, 'id' | 'name' | 'email' | 'role'>;

defineProps<{ users: ListedUser[] }>();

const { t } = useI18n();

const page = usePage();

const roleOptions = computed(() =>
    (['admin', 'staff'] as const).map((role) => ({
        id: role,
        label: t(`users.roles.${role}`),
        description: t(`users.role_descriptions.${role}`),
    })),
);

// The user being edited; null while creating one.
const editedUser = ref<ListedUser | null>(null);
const isDrawerShown = ref(false);

const form = useForm({
    name: '',
    email: '',
    role: 'staff' as Role,
    password: '',
});

const isEditingSelf = computed(
    () => editedUser.value?.id === page.props.auth.user.id,
);

function openDrawer(user: ListedUser | null) {
    editedUser.value = user;
    form.defaults({
        name: user?.name ?? '',
        email: user?.email ?? '',
        role: user?.role ?? 'staff',
        password: '',
    });
    form.reset();
    form.clearErrors();
    isDrawerShown.value = true;
}

function save() {
    const route = editedUser.value ? update(editedUser.value.id) : store();

    form.submit(route, {
        preserveState: true,
        preserveScroll: true,
        onSuccess: () => (isDrawerShown.value = false),
        onFlash: (flash) => {
            if (flash.temporaryPassword) {
                createdUser.value = flash.temporaryPassword;
                isTemporaryPasswordShown.value = true;
            }
        },
    });
}

// Flashed once by the server, so it's lost if the modal is closed: kept for its closing animation.
const createdUser = ref({ name: '', password: '' });
const isTemporaryPasswordShown = ref(false);

// Kept after the modal closes, so its text doesn't empty during the closing animation.
const deletedUser = ref<ListedUser | null>(null);
const isDeleteModalShown = ref(false);
const isDeleting = ref(false);

function confirmDelete(user: ListedUser) {
    deletedUser.value = user;
    isDeleteModalShown.value = true;
}

function deleteUser() {
    if (!deletedUser.value) {
        return;
    }

    router.visit(destroy(deletedUser.value.id), {
        preserveState: true,
        preserveScroll: true,
        onStart: () => (isDeleting.value = true),
        onFinish: () => {
            isDeleting.value = false;
            isDeleteModalShown.value = false;
        },
    });
}

function rowActions(user: ListedUser): NeDropdownItem[] {
    return [
        {
            id: 'delete',
            label: t('users.delete'),
            icon: dropdownIcon(faTrash),
            danger: true,
            disabled: user.id === page.props.auth.user.id,
            action: () => confirmDelete(user),
        },
    ];
}
</script>

<template>
    <div>
        <Head :title="t('users.title')" />
        <NeHeading tag="h1" class="mb-2">{{ t('users.title') }}</NeHeading>
        <div
            class="mb-8 grid gap-x-4 gap-y-2 @lg:grid-cols-[1fr_auto] @lg:items-center"
        >
            <p class="max-w-2xl text-tertiary-neutral">
                {{ t('users.description') }}
            </p>
            <NeButton
                kind="primary"
                size="lg"
                class="mt-2 justify-self-start @lg:mt-0"
                @click="openDrawer(null)"
            >
                <template #prefix>
                    <FontAwesomeIcon :icon="faCirclePlus" aria-hidden="true" />
                </template>
                {{ t('users.create') }}
            </NeButton>
        </div>
        <NeTable :aria-label="t('users.title')" card-breakpoint="md">
            <NeTableHead>
                <NeTableHeadCell>{{ t('users.name') }}</NeTableHeadCell>
                <NeTableHeadCell>{{ t('users.email') }}</NeTableHeadCell>
                <NeTableHeadCell>{{ t('users.role') }}</NeTableHeadCell>
                <NeTableHeadCell>
                    <!-- no header for actions -->
                </NeTableHeadCell>
            </NeTableHead>
            <NeTableBody>
                <NeTableRow v-for="user in users" :key="user.id">
                    <NeTableCell :data-label="t('users.name')">
                        {{ user.name }}
                    </NeTableCell>
                    <NeTableCell :data-label="t('users.email')">
                        <span class="break-all">{{ user.email }}</span>
                    </NeTableCell>
                    <NeTableCell :data-label="t('users.role')">
                        <NeBadgeV2
                            :kind="user.role === 'admin' ? 'indigo' : 'gray'"
                        >
                            {{ t(`users.roles.${user.role}`) }}
                        </NeBadgeV2>
                    </NeTableCell>
                    <NeTableCell :data-label="t('users.actions')">
                        <div class="-ml-2.5 flex gap-2 md:ml-0 md:justify-end">
                            <NeButton kind="tertiary" @click="openDrawer(user)">
                                <template #prefix>
                                    <FontAwesomeIcon
                                        :icon="faPenToSquare"
                                        class="h-4 w-4"
                                        aria-hidden="true"
                                    />
                                </template>
                                {{ t('users.edit') }}
                            </NeButton>
                            <NeDropdown
                                :items="rowActions(user)"
                                align-to-right
                                :open-menu-aria-label="t('users.open_menu')"
                            />
                        </div>
                    </NeTableCell>
                </NeTableRow>
            </NeTableBody>
        </NeTable>

        <AppDrawer
            :is-shown="isDrawerShown"
            :title="editedUser ? t('users.edit_user') : t('users.create')"
            @close="isDrawerShown = false"
        >
            <!-- Enter in a field submits the form -->
            <form id="user-form" @submit.prevent="save">
                <div class="space-y-6">
                    <NeTextInput
                        v-model="form.name"
                        :label="t('users.name')"
                        :invalid-message="form.errors.name"
                        :disabled="form.processing"
                        autocomplete="off"
                    />
                    <NeTextInput
                        v-model="form.email"
                        :label="t('users.email')"
                        :placeholder="t('users.email_placeholder')"
                        :invalid-message="form.errors.email"
                        :disabled="form.processing"
                        type="email"
                        autocomplete="off"
                    />
                    <NeRadioSelection
                        v-model="form.role"
                        :label="t('users.role')"
                        :description="
                            isEditingSelf ? t('users.own_role_locked') : ''
                        "
                        :options="roleOptions"
                        :invalid-message="form.errors.role"
                        :disabled="form.processing || isEditingSelf"
                        name="role"
                    />
                    <NeTextInput
                        v-if="editedUser"
                        v-model="form.password"
                        :label="t('users.password')"
                        :helper-text="t('users.password_keep_helper')"
                        :invalid-message="form.errors.password"
                        :disabled="form.processing"
                        optional
                        :optional-label="t('users.optional')"
                        :show-password-label="t('users.show_password')"
                        :hide-password-label="t('users.hide_password')"
                        is-password
                        autocomplete="new-password"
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
                    {{ t('users.cancel') }}
                </NeButton>
                <NeButton
                    type="submit"
                    form="user-form"
                    kind="primary"
                    size="lg"
                    :disabled="form.processing"
                    :loading="form.processing"
                >
                    {{ editedUser ? t('users.save') : t('users.create') }}
                </NeButton>
            </template>
        </AppDrawer>

        <TemporaryPasswordModal
            :visible="isTemporaryPasswordShown"
            :name="createdUser.name"
            :password="createdUser.password"
            @close="isTemporaryPasswordShown = false"
        />

        <NeModal
            :visible="isDeleteModalShown"
            kind="warning"
            :title="t('users.delete_user')"
            :primary-label="t('users.delete')"
            primary-button-kind="danger"
            :primary-button-loading="isDeleting"
            :primary-button-disabled="isDeleting"
            :cancel-label="t('users.cancel')"
            :close-aria-label="t('users.close')"
            @primary-click="deleteUser"
            @close="isDeleteModalShown = false"
        >
            <p>
                {{ t('users.delete_description', { name: deletedUser?.name }) }}
            </p>
        </NeModal>
    </div>
</template>
