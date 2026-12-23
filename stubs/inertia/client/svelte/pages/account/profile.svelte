<script lang="ts">
    import { useForm, usePage } from '@inertiajs/svelte';
    import Button from '../../components/Button.svelte';
    import Field from '../../components/Field.svelte';
    import PageHeader from '../../components/PageHeader.svelte';
    import Section from '../../components/Section.svelte';
    import Title from '../../components/Title.svelte';
    import type { SharedProps } from '../../support';

    const page = usePage<SharedProps>();
    const user = $derived(page.props.auth.user!);
    const form = useForm(() => ({ name: user.name, email: user.email, current_password: '' }));
    const moved = $derived(form.email.trim().toLowerCase() !== user.email);

    function submit(event: SubmitEvent) {
        event.preventDefault();
        form.put('/profile', {
            preserveScroll: true,
            onSuccess: () => {
                form.name = user.name;
                form.email = user.email;
                form.current_password = '';
            },
            onError: () => {
                form.reset('current_password');
            },
        });
    }
</script>

<div class="fy-narrow">
    <Title title="Profile" />
    <PageHeader title="Profile" description="Your name and login address." />
    <form novalidate onsubmit={submit}>
        <Section title="Your details">
            <Field label="Name" autocomplete="name" bind:value={form.name} error={form.errors.name} />
            <Field label="Email" type="email" autocomplete="email" hint="You log in with this address." bind:value={form.email} error={form.errors.email} />
            {#if moved}
                <Field
                    label="Current password"
                    type="password"
                    autocomplete="current-password"
                    hint="Needed to change your email address."
                    bind:value={form.current_password}
                    error={form.errors.current_password}
                />
            {/if}
            <Button type="submit" variant="primary" loading={form.processing}>Save changes</Button>
        </Section>
    </form>
</div>
