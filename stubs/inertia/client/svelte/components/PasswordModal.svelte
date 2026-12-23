<script lang="ts">
    import { useForm } from '@inertiajs/svelte';
    import Field from './Field.svelte';
    import Modal from './Modal.svelte';

    type Props = {
        method: 'post' | 'delete';
        url: string;
        icon: string;
        title: string;
        description: string;
        submitLabel: string;
        destructive?: boolean;
        onclose: () => void;
    };

    /** Asks for the current password before a sensitive change. */
    let { method, url, onclose, ...modal }: Props = $props();

    const form = useForm({ password: '' });

    const submit = () =>
        form.submit(method, url, {
            preserveScroll: true,
            onSuccess: onclose,
            onError: () => {
                form.reset();
            },
        });
</script>

<Modal {...modal} processing={form.processing} onsubmit={submit} {onclose}>
    <Field label="Current password" type="password" autocomplete="current-password" bind:value={form.password} error={form.errors.password} />
</Modal>
