<script lang="ts">
    import { usePage } from '@inertiajs/svelte';
    import type { Snippet } from 'svelte';
    import type { SharedProps } from '../support';

    let { children }: { children: Snippet } = $props();

    const page = usePage<SharedProps>();
</script>

<main class="fy-auth">
    <div class="fy-auth__inner">
        <a href="/" class="fy-auth__logo" aria-label={page.props.site.name}>
            <span class="fy-logo" aria-hidden="true">{page.props.site.name.charAt(0).toUpperCase()}</span>
        </a>
        {@render children()}
    </div>
</main>
