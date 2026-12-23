<script setup lang="ts">
defineProps<{ title: string; description?: string }>();
</script>

<template>
    <section class="fy-card">
        <div class="fy-card__header">
            <div class="fy-card__title">
                <h2>{{ title }}</h2>
                <slot name="badge" />
            </div>
            <p v-if="description">{{ description }}</p>
        </div>
        <div class="fy-card__body"><slot /></div>
    </section>
</template>
