<script setup lang="ts">
import { router } from '@inertiajs/vue3';
import Modal from './Modal.vue';

const props = defineProps<{ codes: string[] }>();

const copy = () => window.dispatchEvent(new CustomEvent('copy-text', { detail: props.codes.join('\n') }));
const close = () => router.delete('/security/recovery-codes', { preserveScroll: true });
</script>

<template>
    <Modal
        icon="key"
        title="Save your recovery codes"
        description="Each code logs you in once if you lose your phone. Keep them somewhere safe: they are not shown again."
        submit-label="Copy codes"
        dismiss-label="I saved them"
        @submit="copy"
        @close="close"
    >
        <ul class="fy-codes">
            <li v-for="code in codes" :key="code">{{ code }}</li>
        </ul>
    </Modal>
</template>
