<script setup lang="ts">
import { router, useForm } from '@inertiajs/vue3';
import Field from './Field.vue';
import Modal from './Modal.vue';

defineProps<{ secret: string; qr: string }>();

const form = useForm({ code: '' });

const submit = () => form.post('/security/two-factor/confirm', { preserveScroll: true, onError: () => form.reset() });
const cancel = () => router.delete('/security/two-factor/setup', { preserveScroll: true });
</script>

<template>
    <Modal
        icon="shield-check"
        title="Scan the QR code"
        description="Scan this with your authenticator app, then enter the 6-digit code it shows."
        submit-label="Turn on"
        :processing="form.processing"
        @submit="submit"
        @close="cancel"
    >
        <div class="fy-qr">
            <img :src="qr" alt="QR code for your authenticator app" width="176" height="176" />
            <div>
                Can’t scan it? Enter this key in the app:
                <code>{{ secret }}</code>
            </div>
        </div>
        <Field v-model="form.code" label="Code" inputmode="numeric" autocomplete="one-time-code" placeholder="123456" :error="form.errors.code" />
    </Modal>
</template>
