<script lang="ts">
    import { Link, useForm } from '@inertiajs/svelte';
    import Button from '../../components/Button.svelte';
    import Field from '../../components/Field.svelte';
    import Title from '../../components/Title.svelte';

    let { status }: { status: string | null } = $props();

    const form = useForm({ email: '' });

    function submit(event: SubmitEvent) {
        event.preventDefault();
        form.post('/forgot-password', {
            onSuccess: () => {
                form.reset();
            },
        });
    }
</script>

<Title title="Forgot password" />
<h1>Forgot your password?</h1>
<p class="fy-auth__intro">Enter your email address and we send you a link to choose a new one.</p>
{#if status}<p class="fy-notice" role="status">{status}</p>{/if}
<div class="fy-card fy-card--padded">
    <form class="fy-form" novalidate onsubmit={submit}>
        <Field label="Email" type="email" autocomplete="username" autofocus bind:value={form.email} error={form.errors.email} />
        <Button type="submit" variant="primary" wide loading={form.processing}>Send link</Button>
    </form>
</div>
<div class="fy-auth__links">
    <Link href="/login" class="fy-link">Back to log in</Link>
</div>
