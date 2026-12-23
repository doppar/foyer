<script lang="ts">
    import { Link, useForm } from '@inertiajs/svelte';
    import Button from '../../components/Button.svelte';
    import Field from '../../components/Field.svelte';
    import Title from '../../components/Title.svelte';

    let { token, email }: { token: string; email: string } = $props();

    const form = useForm(() => ({ token, email, password: '', password_confirmation: '' }));

    function submit(event: SubmitEvent) {
        event.preventDefault();
        form.post('/reset-password', { onFinish: () => form.reset('password', 'password_confirmation') });
    }
</script>

<Title title="Choose a password" />
<h1>Choose a new password</h1>
<p class="fy-auth__intro">For {email}. You are logged out on all devices.</p>
<div class="fy-card fy-card--padded">
    <form class="fy-form" novalidate onsubmit={submit}>
        <!-- Lets password managers save the right account. -->
        <input type="email" value={email} autocomplete="username" readonly hidden />
        <Field
            label="Password"
            type="password"
            autocomplete="new-password"
            autofocus
            hint="At least 8 characters."
            bind:value={form.password}
            error={form.errors.password ?? form.errors.email}
        />
        <Field
            label="Repeat the password"
            type="password"
            autocomplete="new-password"
            bind:value={form.password_confirmation}
            error={form.errors.password_confirmation}
        />
        <Button type="submit" variant="primary" wide loading={form.processing}>Save password</Button>
    </form>
</div>
<div class="fy-auth__links">
    <Link href="/forgot-password" class="fy-link">Ask for a new link</Link>
</div>
