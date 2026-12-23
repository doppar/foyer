<script setup lang="ts">
import { Head } from '@inertiajs/vue3';
import DevicesSection from '../../components/DevicesSection.vue';
import PageHeader from '../../components/PageHeader.vue';
import PasswordSection from '../../components/PasswordSection.vue';
import RecoveryCodesModal from '../../components/RecoveryCodesModal.vue';
import SetupModal from '../../components/SetupModal.vue';
import TwoFactorSection from '../../components/TwoFactorSection.vue';
import type { Devices, TwoFactor } from '../../support';

defineProps<{
    twoFactor: TwoFactor;
    setup: { secret: string; qr: string } | null;
    recoveryCodes: string[] | null;
    devices: Devices;
}>();
</script>

<template>
    <div class="fy-narrow">
        <Head title="Security" />
        <PageHeader title="Security" description="Protect your login." />
        <div class="fy-stack">
            <TwoFactorSection v-bind="twoFactor" />
            <PasswordSection />
            <DevicesSection :devices="devices" />
        </div>
        <SetupModal v-if="setup" v-bind="setup" />
        <RecoveryCodesModal v-if="recoveryCodes" :codes="recoveryCodes" />
    </div>
</template>
