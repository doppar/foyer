<script setup lang="ts">
import { useForm } from '@inertiajs/vue3';
import Button from './Button.vue';
import Field from './Field.vue';
import Section from './Section.vue';

const form = useForm({ current_password: '', password: '', password_confirmation: '' });

const submit = () => form.put('/security/password', { preserveScroll: true, onSuccess: () => form.reset() });
</script>

<template>
    <form novalidate @submit.prevent="submit">
        <Section title="Password" description="Changing it logs out your other devices.">
            <Field v-model="form.current_password" label="Current password" type="password" autocomplete="current-password" :error="form.errors.current_password" />
            <Field v-model="form.password" label="New password" type="password" autocomplete="new-password" hint="At least 8 characters." :error="form.errors.password" />
            <Field
                v-model="form.password_confirmation"
                label="Repeat new password"
                type="password"
                autocomplete="new-password"
                :error="form.errors.password_confirmation"
            />
            <Button type="submit" :loading="form.processing">Change password</Button>
        </Section>
    </form>
</template>
