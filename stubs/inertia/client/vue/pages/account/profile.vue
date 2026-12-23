<script setup lang="ts">
import { Head, useForm, usePage } from '@inertiajs/vue3';
import { computed } from 'vue';
import Button from '../../components/Button.vue';
import Field from '../../components/Field.vue';
import PageHeader from '../../components/PageHeader.vue';
import Section from '../../components/Section.vue';
import type { SharedProps } from '../../support';

const page = usePage<SharedProps>();
const user = computed(() => page.props.auth.user!);
const form = useForm({ name: user.value.name, email: user.value.email, current_password: '' });
const moved = computed(() => form.email.trim().toLowerCase() !== user.value.email);

const submit = () =>
    form.put('/profile', {
        preserveScroll: true,
        onSuccess: () => {
            form.name = user.value.name;
            form.email = user.value.email;
            form.current_password = '';
        },
        onError: () => form.reset('current_password'),
    });
</script>

<template>
    <div class="fy-narrow">
        <Head title="Profile" />
        <PageHeader title="Profile" description="Your name and login address." />
        <form novalidate @submit.prevent="submit">
            <Section title="Your details">
                <Field v-model="form.name" label="Name" autocomplete="name" :error="form.errors.name" />
                <Field v-model="form.email" label="Email" type="email" autocomplete="email" hint="You log in with this address." :error="form.errors.email" />
                <Field
                    v-if="moved"
                    v-model="form.current_password"
                    label="Current password"
                    type="password"
                    autocomplete="current-password"
                    hint="Needed to change your email address."
                    :error="form.errors.current_password"
                />
                <Button type="submit" variant="primary" :loading="form.processing">Save changes</Button>
            </Section>
        </form>
    </div>
</template>
