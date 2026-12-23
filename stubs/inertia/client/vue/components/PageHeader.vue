<script setup lang="ts">
defineProps<{ title: string; description: string }>();
</script>

<template>
    <div class="fy-heading">
        <div>
            <h1>{{ title }}</h1>
            <p>{{ description }}</p>
        </div>
    </div>
</template>
