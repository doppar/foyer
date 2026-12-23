<script setup lang="ts">
import { computed, onMounted, useId, useTemplateRef } from 'vue';

defineOptions({ inheritAttrs: false });

const props = defineProps<{ label: string; hint?: string; error?: string; autofocus?: boolean }>();
const value = defineModel<string>({ required: true });

const id = useId();
const input = useTemplateRef<HTMLInputElement>('input');
const text = computed(() => props.error ?? props.hint);

onMounted(() => {
    if (props.autofocus) input.value?.focus();
});
</script>

<template>
    <div class="fy-field">
        <label :for="id">{{ label }}</label>
        <input :id="id" ref="input" v-model="value" class="fy-input" :aria-invalid="error !== undefined" :aria-describedby="`${id}-text`" v-bind="$attrs" />
        <p :id="`${id}-text`" :class="error ? 'fy-error' : 'fy-hint'" :hidden="!text">{{ text }}</p>
    </div>
</template>
