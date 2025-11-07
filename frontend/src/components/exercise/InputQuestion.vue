<template>
    <div class="input_container">
        <LUInput
            v-model="inputAnswer"
            class="max-sm:text-sm"
            type="text"
            placeholder="Введите ответ"
            :disabled="readonly"
        />
    </div>
</template>

<script setup lang="ts">
import { LUInput } from '@lu';

const inputAnswer = defineModel<string>({ default: '' });

defineProps<{
    readonly?: boolean;
}>();
</script>
