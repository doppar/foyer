<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3';
import DeviceRow from '../../components/DeviceRow.vue';
import Icon from '../../components/Icon.vue';
import PageHeader from '../../components/PageHeader.vue';
import Section from '../../components/Section.vue';
import type { Devices, TwoFactor } from '../../support';

defineProps<{ twoFactor: TwoFactor; devices: Devices }>();
</script>

<template>
    <Head title="Dashboard" />
    <PageHeader title="Dashboard" description="Your account at a glance." />
    <div class="fy-stats">
        <Link href="/security" class="fy-card fy-card--padded">
            <p class="fy-stat__label">Logged-in devices</p>
            <p class="fy-stat__value">{{ devices.total }}</p>
        </Link>
        <Link href="/security" class="fy-card fy-card--padded">
            <p class="fy-stat__label">Two-factor authentication</p>
            <p class="fy-stat__value">{{ twoFactor.enabled ? 'On' : 'Off' }}</p>
        </Link>
        <Link href="/security" class="fy-card fy-card--padded">
            <p class="fy-stat__label">Unused recovery codes</p>
            <p class="fy-stat__value">{{ twoFactor.recoveryCodesLeft }}</p>
        </Link>
    </div>
    <Section title="Where you are logged in" description="Do you see a device you do not know? Log it out and change your password.">
        <DeviceRow v-for="(device, index) in devices.items.slice(0, 5)" :key="index" :device="device" />
        <Link href="/security" class="fy-button"><Icon name="shield-check" /> Security settings</Link>
    </Section>
</template>
