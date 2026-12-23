<script setup lang="ts">
import { Head, Link, useForm } from '@inertiajs/vue3';
import Button from '../../components/Button.vue';
import Field from '../../components/Field.vue';

const form = useForm({ code: '', recovery: false });

const submit = () => form.post('/login/two-factor', { onError: () => form.reset('code') });

const switchMethod = () => {
    form.code = '';
    form.recovery = !form.recovery;
    form.clearErrors();
};
</script>

<template>
    <Head title="Two-factor authentication" />
    <h1>Enter your {{ form.recovery ? 'recovery code' : 'login code' }}</h1>
    <div class="fy-card fy-card--padded">
        <form class="fy-form" novalidate @submit.prevent="submit">
            <Field
                :key="String(form.recovery)"
                v-model="form.code"
                :label="form.recovery ? 'Recovery code' : 'Code'"
                :hint="form.recovery ? 'Each recovery code works once.' : 'Open your authenticator app to see the 6-digit code.'"
                :inputmode="form.recovery ? 'text' : 'numeric'"
                :autocomplete="form.recovery ? 'off' : 'one-time-code'"
                :placeholder="form.recovery ? 'abcde-12345' : '123456'"
                autofocus
                :error="form.errors.code"
            />
            <Button type="submit" variant="primary" wide :loading="form.processing">Log in</Button>
            <Button variant="ghost" wide @click="switchMethod">{{ form.recovery ? 'Use your authenticator app' : 'Use a recovery code' }}</Button>
        </form>
    </div>
    <div class="fy-auth__links">
        <Link href="/login" class="fy-link">Back to log in</Link>
    </div>
</template>
