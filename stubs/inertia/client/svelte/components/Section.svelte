<script lang="ts">
    import type { Snippet } from 'svelte';

    let { title, description, badge, children }: { title: string; description?: string; badge?: Snippet; children: Snippet } = $props();
</script>

<section class="fy-card">
    <div class="fy-card__header">
        <div class="fy-card__title">
            <h2>{title}</h2>
            {@render badge?.()}
        </div>
        {#if description}<p>{description}</p>{/if}
    </div>
    <div class="fy-card__body">{@render children()}</div>
</section>
