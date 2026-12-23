<script lang="ts">
    import { usePage } from '@inertiajs/svelte';
    import type { Snippet } from 'svelte';
    import type { SharedProps } from '../support';

    let { children }: { children: Snippet } = $props();

    const page = usePage<SharedProps>();
</script>

<main class="fy-auth">
    <div class="fy-auth__inner">
        <a href="/" class="fy-auth__logo">
            <img src={page.props.site.logo} alt={page.props.site.name} class="fy-logo" />
        </a>
        {@render children()}
    </div>
</main>
