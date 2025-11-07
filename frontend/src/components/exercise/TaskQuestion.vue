<template>
    <LUTextarea v-model="taskAnswer" placeholder="Введите ответ" rows="6" class="mb-4" :disabled="readonly" />
</template>

<script setup lang="ts">
import { LUTextarea } from '@lu';

const taskAnswer = defineModel<string>({ default: '' });

const props = defineProps<{
    readonly?: boolean;
}>();
</script>
