<script setup lang="ts">
import { usePage } from '@inertiajs/vue3';
import type { SharedProps } from '../support';

const page = usePage<SharedProps>();
</script>

<template>
    <main class="fy-auth">
        <div class="fy-auth__inner">
            <a href="/" class="fy-auth__logo" :aria-label="page.props.site.name">
                <span class="fy-logo" aria-hidden="true">{{ page.props.site.name.charAt(0).toUpperCase() }}</span>
            </a>
            <slot />
        </div>
    </main>
</template>
