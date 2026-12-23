<script setup lang="ts">
import { Head, Link, useForm } from '@inertiajs/vue3';
import Button from '../../components/Button.vue';
import Field from '../../components/Field.vue';

const props = defineProps<{ token: string; email: string }>();

const form = useForm({ token: props.token, email: props.email, password: '', password_confirmation: '' });

const submit = () => form.post('/reset-password', { onFinish: () => form.reset('password', 'password_confirmation') });
</script>

<template>
    <Head title="Choose a password" />
    <h1>Choose a new password</h1>
    <p class="fy-auth__intro">For {{ email }}. You are logged out on all devices.</p>
    <div class="fy-card fy-card--padded">
        <form class="fy-form" novalidate @submit.prevent="submit">
            <!-- Lets password managers save the right account. -->
            <input type="email" :value="email" autocomplete="username" readonly hidden />
            <Field
                v-model="form.password"
                label="Password"
                type="password"
                autocomplete="new-password"
                autofocus
                hint="At least 8 characters."
                :error="form.errors.password ?? form.errors.email"
            />
            <Field
                v-model="form.password_confirmation"
                label="Repeat the password"
                type="password"
                autocomplete="new-password"
                :error="form.errors.password_confirmation"
            />
            <Button type="submit" variant="primary" wide :loading="form.processing">Save password</Button>
        </form>
    </div>
    <div class="fy-auth__links">
        <Link href="/forgot-password" class="fy-link">Ask for a new link</Link>
    </div>
</template>
