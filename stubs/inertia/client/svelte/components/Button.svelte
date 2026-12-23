<script lang="ts">
    import type { HTMLButtonAttributes } from 'svelte/elements';

    type Props = HTMLButtonAttributes & {
        variant?: 'primary' | 'danger' | 'ghost' | 'remove';
        wide?: boolean;
        loading?: boolean;
    };

    let { variant, wide = false, loading = false, type = 'button', disabled = false, children, ...rest }: Props = $props();
</script>

<button
    {type}
    class={['fy-button', variant && `fy-button--${variant}`, wide && 'fy-button--wide']}
    disabled={disabled || loading}
    data-loading={loading || undefined}
    {...rest}
>
    {@render children?.()}
</button>
