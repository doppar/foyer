<script lang="ts">
    import { siteName } from '../support';

    let { title }: { title: string } = $props();
</script>

<svelte:head>
    <title>{title} - {siteName()}</title>
</svelte:head>
