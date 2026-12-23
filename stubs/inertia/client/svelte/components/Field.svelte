<script lang="ts">
    import { onMount } from 'svelte';
    import type { HTMLInputAttributes } from 'svelte/elements';

    type Props = Omit<HTMLInputAttributes, 'value'> & {
        label: string;
        value: string;
        hint?: string;
        error?: string;
    };

    let { label, value = $bindable(), hint, error, autofocus = false, ...rest }: Props = $props();

    const id = $props.id();
    const text = $derived(error ?? hint);
    let input: HTMLInputElement;

    onMount(() => {
        if (autofocus) input.focus();
    });
</script>

<div class="fy-field">
    <label for={id}>{label}</label>
    <input {id} bind:this={input} bind:value class="fy-input" aria-invalid={error !== undefined} aria-describedby={`${id}-text`} {...rest} />
    <p id={`${id}-text`} class={error ? 'fy-error' : 'fy-hint'} hidden={!text}>{text}</p>
</div>
