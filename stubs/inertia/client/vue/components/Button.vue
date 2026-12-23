<script setup lang="ts">
type Props = {
    variant?: 'primary' | 'danger' | 'ghost' | 'remove';
    type?: 'button' | 'submit';
    wide?: boolean;
    loading?: boolean;
    disabled?: boolean;
};

withDefaults(defineProps<Props>(), { type: 'button', variant: undefined });
</script>

<template>
    <button
        :type="type"
        :class="['fy-button', variant && `fy-button--${variant}`, { 'fy-button--wide': wide }]"
        :disabled="disabled || loading"
        :data-loading="loading || undefined"
    >
        <slot />
    </button>
</template>
