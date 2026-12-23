<script setup lang="ts">
import { Head, Link, useForm, usePage } from '@inertiajs/vue3';
import Button from '../../components/Button.vue';
import type { SharedProps } from '../../support';

defineProps<{ status: string | null }>();

const page = usePage<SharedProps>();
const form = useForm({ email: '' });
</script>

<template>
    <Head title="Confirm your email address" />
    <h1>Confirm your email address</h1>
    <p class="fy-auth__intro">We have sent a link to {{ page.props.auth.user?.email }}. Open it to continue.</p>
    <p v-if="status" class="fy-notice" role="status">{{ status }}</p>
    <div class="fy-card fy-card--padded">
        <form class="fy-form" @submit.prevent="form.post('/verify-email')">
            <Button type="submit" variant="primary" wide :loading="form.processing">Send the link again</Button>
            <p v-if="form.errors.email" class="fy-error" role="alert">{{ form.errors.email }}</p>
        </form>
    </div>
    <div class="fy-auth__links">
        <Link href="/logout" method="post" as="button" type="button" class="fy-link">Log out</Link>
    </div>
</template>
