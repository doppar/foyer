<script setup lang="ts">
import { iconPath } from '../support';

withDefaults(defineProps<{ name: string; size?: number }>(), { size: 16 });
</script>

<template>
    <svg :width="size" :height="size" viewBox="0 0 256 256" aria-hidden="true">
        <path :d="iconPath(name)" />
    </svg>
</template>
