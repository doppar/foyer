<script lang="ts">
    import { router, useForm } from '@inertiajs/svelte';
    import Field from './Field.svelte';
    import Modal from './Modal.svelte';

    let { secret, qr }: { secret: string; qr: string } = $props();

    const form = useForm({ code: '' });

    const submit = () =>
        form.post('/security/two-factor/confirm', {
            preserveScroll: true,
            onError: () => {
                form.reset();
            },
        });
    const cancel = () => router.delete('/security/two-factor/setup', { preserveScroll: true });
</script>

<Modal
    icon="shield-check"
    title="Scan the QR code"
    description="Scan this with your authenticator app, then enter the 6-digit code it shows."
    submitLabel="Turn on"
    processing={form.processing}
    onsubmit={submit}
    onclose={cancel}
>
    <div class="fy-qr">
        <img src={qr} alt="QR code for your authenticator app" width="176" height="176" />
        <div>
            Can’t scan it? Enter this key in the app:
            <code>{secret}</code>
        </div>
    </div>
    <Field label="Code" inputmode="numeric" autocomplete="one-time-code" placeholder="123456" bind:value={form.code} error={form.errors.code} />
</Modal>
