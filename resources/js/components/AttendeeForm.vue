<script setup lang="ts">
import { NeCheckbox, NeTextInput } from '@nethesis/vue-components';
import { useI18n } from 'vue-i18n';

export type AttendeeFields = {
    first_name: string;
    last_name: string;
    email: string;
    company: string;
    job_role: string;
    is_sponsor: boolean;
    allows_photos: boolean;
    allows_data_sharing: boolean;
};

defineProps<{
    id: string;
    errors: Partial<Record<keyof AttendeeFields, string>>;
    disabled?: boolean;
}>();

const fields = defineModel<AttendeeFields>('fields', { required: true });

const emit = defineEmits<{ submit: [] }>();

const { t } = useI18n();
</script>

<template>
    <!-- Enter in a field submits the form -->
    <form :id="id" @submit.prevent="emit('submit')">
        <div class="space-y-6">
            <NeTextInput
                v-model="fields.first_name"
                :label="t('attendees.first_name')"
                :invalid-message="errors.first_name"
                :disabled="disabled"
                autocomplete="off"
            />
            <NeTextInput
                v-model="fields.last_name"
                :label="t('attendees.last_name')"
                :invalid-message="errors.last_name"
                :disabled="disabled"
                autocomplete="off"
            />
            <NeTextInput
                v-model="fields.email"
                :label="t('attendees.email')"
                :placeholder="t('attendees.email_placeholder')"
                :invalid-message="errors.email"
                :disabled="disabled"
                type="email"
                autocomplete="off"
            />
            <NeTextInput
                v-model="fields.company"
                :label="t('attendees.company')"
                :invalid-message="errors.company"
                :disabled="disabled"
                optional
                :optional-label="t('attendees.optional')"
                autocomplete="off"
            />
            <NeTextInput
                v-model="fields.job_role"
                :label="t('attendees.job_role')"
                :invalid-message="errors.job_role"
                :disabled="disabled"
                optional
                :optional-label="t('attendees.optional')"
                autocomplete="off"
            />
            <NeCheckbox
                v-model="fields.is_sponsor"
                :label="t('attendees.is_sponsor')"
                :disabled="disabled"
            />
            <NeCheckbox
                v-model="fields.allows_photos"
                :label="t('attendees.allows_photos')"
                :disabled="disabled"
            />
            <NeCheckbox
                v-model="fields.allows_data_sharing"
                :label="t('attendees.allows_data_sharing')"
                :disabled="disabled"
            />
        </div>
    </form>
</template>
