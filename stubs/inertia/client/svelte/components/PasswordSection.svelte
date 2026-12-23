<script lang="ts">
    import { useForm } from '@inertiajs/svelte';
    import Button from './Button.svelte';
    import Field from './Field.svelte';
    import Section from './Section.svelte';

    const form = useForm({ current_password: '', password: '', password_confirmation: '' });

    function submit(event: SubmitEvent) {
        event.preventDefault();
        form.put('/security/password', {
            preserveScroll: true,
            onSuccess: () => {
                form.reset();
            },
        });
    }
</script>

<form novalidate onsubmit={submit}>
    <Section title="Password" description="Changing it logs out your other devices.">
        <Field label="Current password" type="password" autocomplete="current-password" bind:value={form.current_password} error={form.errors.current_password} />
        <Field label="New password" type="password" autocomplete="new-password" hint="At least 8 characters." bind:value={form.password} error={form.errors.password} />
        <Field
            label="Repeat new password"
            type="password"
            autocomplete="new-password"
            bind:value={form.password_confirmation}
            error={form.errors.password_confirmation}
        />
        <Button type="submit" loading={form.processing}>Change password</Button>
    </Section>
</form>
