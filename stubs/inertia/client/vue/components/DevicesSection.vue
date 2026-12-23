<script setup lang="ts">
import { computed, ref } from 'vue';
import type { Devices } from '../support';
import Button from './Button.vue';
import DeviceRow from './DeviceRow.vue';
import Icon from './Icon.vue';
import PasswordModal from './PasswordModal.vue';
import Section from './Section.vue';

const props = defineProps<{ devices: Devices }>();

const asking = ref(false);
const hidden = computed(() => props.devices.total - props.devices.items.length);
</script>

<template>
    <Section title="Devices" description="Lost a device, or logged in somewhere else? Log out everywhere except here.">
        <DeviceRow v-for="(device, index) in devices.items" :key="index" :device="device" />
        <p v-if="hidden > 0" class="fy-hint">And {{ hidden }} more.</p>
        <Button @click="asking = true"><Icon name="sign-out" /> Log out other devices</Button>

        <PasswordModal
            v-if="asking"
            method="delete"
            url="/security/sessions"
            icon="sign-out"
            title="Log out other devices"
            description="Every device except this one is logged out, including those with “Keep me logged in”."
            submit-label="Log out devices"
            @close="asking = false"
        />
    </Section>
</template>
