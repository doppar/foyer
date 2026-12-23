<script setup lang="ts">
import { Head, Link, useForm } from '@inertiajs/vue3';
import Button from '../../components/Button.vue';
import Field from '../../components/Field.vue';

defineProps<{ status: string | null }>();

const form = useForm({ email: '' });

const submit = () => form.post('/forgot-password', { onSuccess: () => form.reset() });
</script>

<template>
    <Head title="Forgot password" />
    <h1>Forgot your password?</h1>
    <p class="fy-auth__intro">Enter your email address and we send you a link to choose a new one.</p>
    <p v-if="status" class="fy-notice" role="status">{{ status }}</p>
    <div class="fy-card fy-card--padded">
        <form class="fy-form" novalidate @submit.prevent="submit">
            <Field v-model="form.email" label="Email" type="email" autocomplete="username" autofocus :error="form.errors.email" />
            <Button type="submit" variant="primary" wide :loading="form.processing">Send link</Button>
        </form>
    </div>
    <div class="fy-auth__links">
        <Link href="/login" class="fy-link">Back to log in</Link>
    </div>
</template>
