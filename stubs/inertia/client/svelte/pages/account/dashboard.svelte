<script lang="ts">
    import { Link } from '@inertiajs/svelte';
    import DeviceRow from '../../components/DeviceRow.svelte';
    import Icon from '../../components/Icon.svelte';
    import PageHeader from '../../components/PageHeader.svelte';
    import Section from '../../components/Section.svelte';
    import Title from '../../components/Title.svelte';
    import type { Devices, TwoFactor } from '../../support';

    let { twoFactor, devices }: { twoFactor: TwoFactor; devices: Devices } = $props();

    const stats = $derived([
        ['Logged-in devices', devices.total],
        ['Two-factor authentication', twoFactor.enabled ? 'On' : 'Off'],
        ['Unused recovery codes', twoFactor.recoveryCodesLeft],
    ]);
</script>

<Title title="Dashboard" />
<PageHeader title="Dashboard" description="Your account at a glance." />
<div class="fy-stats">
    {#each stats as [label, value] (label)}
        <Link href="/security" class="fy-card fy-card--padded">
            <p class="fy-stat__label">{label}</p>
            <p class="fy-stat__value">{value}</p>
        </Link>
    {/each}
</div>
<Section title="Where you are logged in" description="Do you see a device you do not know? Log it out and change your password.">
    {#each devices.items.slice(0, 5) as device, index (index)}
        <DeviceRow {device} />
    {/each}
    <Link href="/security" class="fy-button"><Icon name="shield-check" /> Security settings</Link>
</Section>
