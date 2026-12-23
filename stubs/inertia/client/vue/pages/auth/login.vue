<script setup lang="ts">
import { Head, Link, useForm, usePage } from '@inertiajs/vue3';
import Button from '../../components/Button.vue';
import Field from '../../components/Field.vue';
import type { SharedProps } from '../../support';

defineProps<{ status: string | null }>();

const page = usePage<SharedProps>();
const form = useForm({ email: '', password: '', remember: false });

const submit = () => form.post('/login', { onFinish: () => form.reset('password') });
</script>

<template>
    <Head title="Log in" />
    <h1>Log in to {{ page.props.site.name }}</h1>
    <p v-if="status" class="fy-notice" role="status">{{ status }}</p>
    <div class="fy-card fy-card--padded">
        <form class="fy-form" novalidate @submit.prevent="submit">
            <Field v-model="form.email" label="Email" type="email" autocomplete="username" autofocus :error="form.errors.email" />
            <Field v-model="form.password" label="Password" type="password" autocomplete="current-password" :error="form.errors.password" />
            <label class="fy-checkbox">
                <input v-model="form.remember" type="checkbox" />
                <span>Keep me logged in</span>
            </label>
            <Button type="submit" variant="primary" wide :loading="form.processing">Log in</Button>
        </form>
    </div>
    <div class="fy-auth__links">
        <Link href="/forgot-password" class="fy-link">Forgot password?</Link>
        <Link v-if="page.props.site.registration" href="/register" class="fy-link">Create an account</Link>
    </div>
</template>
