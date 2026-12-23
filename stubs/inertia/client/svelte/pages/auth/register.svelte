<script lang="ts">
    import { Link, useForm } from '@inertiajs/svelte';
    import Button from '../../components/Button.svelte';
    import Field from '../../components/Field.svelte';
    import Title from '../../components/Title.svelte';

    const form = useForm({ name: '', email: '', password: '', password_confirmation: '' });

    function submit(event: SubmitEvent) {
        event.preventDefault();
        form.post('/register');
    }
</script>

<Title title="Create an account" />
<h1>Create an account</h1>
<div class="fy-card fy-card--padded">
    <form class="fy-form" novalidate onsubmit={submit}>
        <Field label="Name" autocomplete="name" autofocus bind:value={form.name} error={form.errors.name} />
        <Field label="Email" type="email" autocomplete="username" bind:value={form.email} error={form.errors.email} />
        <Field label="Password" type="password" autocomplete="new-password" hint="At least 8 characters." bind:value={form.password} error={form.errors.password} />
        <Field
            label="Repeat the password"
            type="password"
            autocomplete="new-password"
            bind:value={form.password_confirmation}
            error={form.errors.password_confirmation}
        />
        <Button type="submit" variant="primary" wide loading={form.processing}>Create account</Button>
    </form>
</div>
<div class="fy-auth__links">
    <Link href="/login" class="fy-link">Log in instead</Link>
</div>
