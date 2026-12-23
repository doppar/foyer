<script lang="ts">
    import { Link, useForm, usePage } from '@inertiajs/svelte';
    import Button from '../../components/Button.svelte';
    import Title from '../../components/Title.svelte';
    import type { SharedProps } from '../../support';

    let { status }: { status: string | null } = $props();

    const page = usePage<SharedProps>();
    const form = useForm({ email: '' });

    function submit(event: SubmitEvent) {
        event.preventDefault();
        form.post('/verify-email');
    }
</script>

<Title title="Confirm your email address" />
<h1>Confirm your email address</h1>
<p class="fy-auth__intro">We have sent a link to {page.props.auth.user?.email}. Open it to continue.</p>
{#if status}<p class="fy-notice" role="status">{status}</p>{/if}
<div class="fy-card fy-card--padded">
    <form class="fy-form" onsubmit={submit}>
        <Button type="submit" variant="primary" wide loading={form.processing}>Send the link again</Button>
        {#if form.errors.email}<p class="fy-error" role="alert">{form.errors.email}</p>{/if}
    </form>
</div>
<div class="fy-auth__links">
    <Link href="/logout" method="post" as="button" type="button" class="fy-link">Log out</Link>
</div>
