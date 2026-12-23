<script lang="ts">
    import { Link, useForm, usePage } from '@inertiajs/svelte';
    import Button from '../../components/Button.svelte';
    import Field from '../../components/Field.svelte';
    import Title from '../../components/Title.svelte';
    import type { SharedProps } from '../../support';

    let { status }: { status: string | null } = $props();

    const page = usePage<SharedProps>();
    const form = useForm({ email: '', password: '', remember: false });

    function submit(event: SubmitEvent) {
        event.preventDefault();
        form.post('/login', { onFinish: () => form.reset('password') });
    }
</script>

<Title title="Log in" />
<h1>Log in to {page.props.site.name}</h1>
{#if status}<p class="fy-notice" role="status">{status}</p>{/if}
<div class="fy-card fy-card--padded">
    <form class="fy-form" novalidate onsubmit={submit}>
        <Field label="Email" type="email" autocomplete="username" autofocus bind:value={form.email} error={form.errors.email} />
        <Field label="Password" type="password" autocomplete="current-password" bind:value={form.password} error={form.errors.password} />
        <label class="fy-checkbox">
            <input type="checkbox" bind:checked={form.remember} />
            <span>Keep me logged in</span>
        </label>
        <Button type="submit" variant="primary" wide loading={form.processing}>Log in</Button>
    </form>
</div>
<div class="fy-auth__links">
    <Link href="/forgot-password" class="fy-link">Forgot password?</Link>
    {#if page.props.site.registration}<Link href="/register" class="fy-link">Create an account</Link>{/if}
</div>
