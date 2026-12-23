<script lang="ts">
    import { router } from '@inertiajs/svelte';
    import Modal from './Modal.svelte';

    let { codes }: { codes: string[] } = $props();

    const copy = () => window.dispatchEvent(new CustomEvent('copy-text', { detail: codes.join('\n') }));
    const close = () => router.delete('/security/recovery-codes', { preserveScroll: true });
</script>

<Modal
    icon="key"
    title="Save your recovery codes"
    description="Each code logs you in once if you lose your phone. Keep them somewhere safe: they are not shown again."
    submitLabel="Copy codes"
    dismissLabel="I saved them"
    onsubmit={copy}
    onclose={close}
>
    <ul class="fy-codes">
        {#each codes as code (code)}
            <li>{code}</li>
        {/each}
    </ul>
</Modal>
