<script setup lang="ts">
import { usePage } from '@inertiajs/vue3';
import type { SharedProps } from '../support';

const page = usePage<SharedProps>();
</script>

<template>
    <main class="fy-auth">
        <div class="fy-auth__inner">
            <a href="/" class="fy-auth__logo">
                <img :src="page.props.site.logo" :alt="page.props.site.name" class="fy-logo">
            </a>
            <slot />
        </div>
    </main>
</template>
