<script lang="ts">
    import DevicesSection from '../../components/DevicesSection.svelte';
    import PageHeader from '../../components/PageHeader.svelte';
    import PasswordSection from '../../components/PasswordSection.svelte';
    import RecoveryCodesModal from '../../components/RecoveryCodesModal.svelte';
    import SetupModal from '../../components/SetupModal.svelte';
    import Title from '../../components/Title.svelte';
    import TwoFactorSection from '../../components/TwoFactorSection.svelte';
    import type { Devices, TwoFactor } from '../../support';

    type Props = {
        twoFactor: TwoFactor;
        setup: { secret: string; qr: string } | null;
        recoveryCodes: string[] | null;
        devices: Devices;
    };

    let { twoFactor, setup, recoveryCodes, devices }: Props = $props();
</script>

<div class="fy-narrow">
    <Title title="Security" />
    <PageHeader title="Security" description="Protect your login." />
    <div class="fy-stack">
        <TwoFactorSection {...twoFactor} />
        <PasswordSection />
        <DevicesSection {devices} />
    </div>
    {#if setup}<SetupModal {...setup} />{/if}
    {#if recoveryCodes}<RecoveryCodesModal codes={recoveryCodes} />{/if}
</div>
