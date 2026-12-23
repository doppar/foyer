<script setup lang="ts">
import { onBeforeUnmount, onMounted, useId, useTemplateRef } from 'vue';
import Button from './Button.vue';
import Icon from './Icon.vue';

type Props = {
    icon: string;
    title: string;
    description: string;
    submitLabel: string;
    dismissLabel?: string;
    destructive?: boolean;
    processing?: boolean;
};

/** A window over the page, open for as long as it is rendered. */
const props = withDefaults(defineProps<Props>(), { dismissLabel: 'Cancel' });
const emit = defineEmits<{ submit: []; close: [] }>();

const id = useId();
const dialog = useTemplateRef<HTMLDialogElement>('dialog');

const cancel = () => {
    if (!props.processing) emit('close');
};

onMounted(() => dialog.value?.showModal());
onBeforeUnmount(() => dialog.value?.close());
</script>

<template>
    <dialog ref="dialog" class="fy-modal" :aria-labelledby="`${id}-title`" :aria-describedby="`${id}-intro`" @cancel.prevent="cancel">
        <form :id="id" class="fy-modal__card" novalidate @submit.prevent="emit('submit')">
            <h2 :id="`${id}-title`" class="fy-modal__title">
                <span class="fy-modal__icon"><Icon :name="icon" :size="20" /></span>
                {{ title }}
            </h2>
            <p :id="`${id}-intro`" class="fy-modal__intro">{{ description }}</p>
            <div class="fy-stack"><slot /></div>
        </form>
        <div class="fy-modal__actions">
            <Button variant="ghost" :disabled="processing" @click="emit('close')">{{ dismissLabel }}</Button>
            <Button type="submit" :form="id" :variant="destructive ? 'danger' : 'primary'" :loading="processing">{{ submitLabel }}</Button>
        </div>
    </dialog>
</template>
