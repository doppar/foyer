<script lang="ts">
    import type { Devices } from '../support';
    import Button from './Button.svelte';
    import DeviceRow from './DeviceRow.svelte';
    import Icon from './Icon.svelte';
    import PasswordModal from './PasswordModal.svelte';
    import Section from './Section.svelte';

    let { devices }: { devices: Devices } = $props();

    let asking = $state(false);
    const hidden = $derived(devices.total - devices.items.length);
</script>

<Section title="Devices" description="Lost a device, or logged in somewhere else? Log out everywhere except here.">
    {#each devices.items as device, index (index)}
        <DeviceRow {device} />
    {/each}
    {#if hidden > 0}<p class="fy-hint">And {hidden} more.</p>{/if}
    <Button onclick={() => (asking = true)}><Icon name="sign-out" /> Log out other devices</Button>

    {#if asking}
        <PasswordModal
            method="delete"
            url="/security/sessions"
            icon="sign-out"
            title="Log out other devices"
            description="Every device except this one is logged out, including those with “Keep me logged in”."
            submitLabel="Log out devices"
            onclose={() => (asking = false)}
        />
    {/if}
</Section>
