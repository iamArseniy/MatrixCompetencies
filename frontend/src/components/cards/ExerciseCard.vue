<template>
    <BaseCard :description="description" :name="name" @click="$emit('click')">
        <template #badge>
            <LUTooltip>
                <LUTooltipTrigger as-child>
                    <div
                        :class="`absolute left-6 top-6 h-4 w-4 rounded-full transition-transform hover:scale-125 ${ExerciseStatus[status].color}`"
                    />
                </LUTooltipTrigger>
                <LUTooltipContent>
                    <span>{{ ExerciseStatus[status].toggleText }}</span>
                </LUTooltipContent>
            </LUTooltip>
        </template>
        <template #button>
            <LUButton class="w-full">{{ ExerciseStatus[status].buttonText }}</LUButton>
        </template>
    </BaseCard>
</template>

<script setup lang="ts">
import { ExerciseStatus } from '@common/types/exerciseStatus.ts';
import BaseCard from '@components/cards/BaseCard.vue';
import { LUButton, LUTooltip, LUTooltipContent, LUTooltipTrigger } from '@lu';

defineProps<{
    name: string;
    description: string;
    status: keyof typeof ExerciseStatus;
}>();

defineEmits(['click']);
</script>
