<script lang="ts">
    import { onMount, type Snippet } from 'svelte';
    import Button from './Button.svelte';
    import Icon from './Icon.svelte';

    type Props = {
        icon: string;
        title: string;
        description: string;
        submitLabel: string;
        dismissLabel?: string;
        destructive?: boolean;
        processing?: boolean;
        onsubmit: () => void;
        onclose: () => void;
        children: Snippet;
    };

    /** A window over the page, open for as long as it is rendered. */
    let { icon, title, description, submitLabel, dismissLabel = 'Cancel', destructive = false, processing = false, onsubmit, onclose, children }: Props = $props();

    const id = $props.id();
    let dialog: HTMLDialogElement;

    onMount(() => {
        dialog.showModal();
    });

    function submit(event: SubmitEvent) {
        event.preventDefault();
        onsubmit();
    }

    function cancel(event: Event) {
        event.preventDefault();
        if (!processing) onclose();
    }
</script>

<dialog bind:this={dialog} class="fy-modal" aria-labelledby={`${id}-title`} aria-describedby={`${id}-intro`} oncancel={cancel}>
    <form {id} class="fy-modal__card" novalidate onsubmit={submit}>
        <h2 id={`${id}-title`} class="fy-modal__title">
            <span class="fy-modal__icon"><Icon name={icon} size={20} /></span>
            {title}
        </h2>
        <p id={`${id}-intro`} class="fy-modal__intro">{description}</p>
        <div class="fy-stack">{@render children()}</div>
    </form>
    <div class="fy-modal__actions">
        <Button variant="ghost" disabled={processing} onclick={onclose}>{dismissLabel}</Button>
        <Button type="submit" form={id} variant={destructive ? 'danger' : 'primary'} loading={processing}>{submitLabel}</Button>
    </div>
</dialog>
