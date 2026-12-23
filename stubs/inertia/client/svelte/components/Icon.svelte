<script lang="ts">
    import { iconPath } from '../support';

    let { name, size = 16 }: { name: string; size?: number } = $props();
</script>

<svg width={size} height={size} viewBox="0 0 256 256" aria-hidden="true">
    <path d={iconPath(name)} />
</svg>
