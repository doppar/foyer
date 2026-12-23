<script setup lang="ts">
import { Head, Link, useForm } from '@inertiajs/vue3';
import Button from '../../components/Button.vue';
import Field from '../../components/Field.vue';

const form = useForm({ name: '', email: '', password: '', password_confirmation: '' });
</script>

<template>
    <Head title="Create an account" />
    <h1>Create an account</h1>
    <div class="fy-card fy-card--padded">
        <form class="fy-form" novalidate @submit.prevent="form.post('/register')">
            <Field v-model="form.name" label="Name" autocomplete="name" autofocus :error="form.errors.name" />
            <Field v-model="form.email" label="Email" type="email" autocomplete="username" :error="form.errors.email" />
            <Field v-model="form.password" label="Password" type="password" autocomplete="new-password" hint="At least 8 characters." :error="form.errors.password" />
            <Field
                v-model="form.password_confirmation"
                label="Repeat the password"
                type="password"
                autocomplete="new-password"
                :error="form.errors.password_confirmation"
            />
            <Button type="submit" variant="primary" wide :loading="form.processing">Create account</Button>
        </form>
    </div>
    <div class="fy-auth__links">
        <Link href="/login" class="fy-link">Log in instead</Link>
    </div>
</template>
