<script setup lang="ts">
import { useForm } from '@inertiajs/vue3';
import Field from './Field.vue';
import Modal from './Modal.vue';

type Props = {
    method: 'post' | 'delete';
    url: string;
    icon: string;
    title: string;
    description: string;
    submitLabel: string;
    destructive?: boolean;
};

/** Asks for the current password before a sensitive change. */
const props = defineProps<Props>();
const emit = defineEmits<{ close: [] }>();

const form = useForm({ password: '' });

const submit = () =>
    form.submit(props.method, props.url, {
        preserveScroll: true,
        onSuccess: () => emit('close'),
        onError: () => form.reset(),
    });
</script>

<template>
    <Modal
        :icon="icon"
        :title="title"
        :description="description"
        :submit-label="submitLabel"
        :destructive="destructive"
        :processing="form.processing"
        @submit="submit"
        @close="emit('close')"
    >
        <Field v-model="form.password" label="Current password" type="password" autocomplete="current-password" :error="form.errors.password" />
    </Modal>
</template>
