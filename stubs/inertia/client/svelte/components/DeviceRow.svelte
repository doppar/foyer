<script lang="ts">
    import type { Device } from '../support';
    import Icon from './Icon.svelte';

    let { device }: { device: Device } = $props();
</script>

<div class="fy-device">
    <Icon name={device.mobile ? 'device-mobile' : 'desktop'} size={22} />
    <div>
        <p class="fy-device__name">{device.browser} on {device.platform}</p>
        <p class="fy-device__meta">{device.ip} · {device.seen}</p>
    </div>
    {#if device.current}<span class="fy-badge fy-badge--success">This device</span>{/if}
</div>
