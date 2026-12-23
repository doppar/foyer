<script setup lang="ts">
import type { Device } from '../support';
import Icon from './Icon.vue';

defineProps<{ device: Device }>();
</script>

<template>
    <div class="fy-device">
        <Icon :name="device.mobile ? 'device-mobile' : 'desktop'" :size="22" />
        <div>
            <p class="fy-device__name">{{ device.browser }} on {{ device.platform }}</p>
            <p class="fy-device__meta">{{ device.ip }} · {{ device.seen }}</p>
        </div>
        <span v-if="device.current" class="fy-badge fy-badge--success">This device</span>
    </div>
</template>
