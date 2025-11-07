<template>
    <Textarea v-model="model" :class="props.class" />
</template>

<script setup lang="ts">
import { type HTMLAttributes, computed } from 'vue';

import { Textarea } from '@/components/ui/textarea';

const props = defineProps<{
    class?: HTMLAttributes['class'];
    modelValue?: string | number;
}>();

const emits = defineEmits<{
    (e: 'update:modelValue', payload: string | number): void;
}>();

const model = computed({
    get: () => props.modelValue,
    set: (value) => emits('update:modelValue', value ?? ''),
});
</script>
