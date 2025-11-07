<template>
    <div class="flex justify-left items-center gap-2 h-7 w-full font-medium">
        <span class="name"> {{ truncateText(data.exercise.name, MAX_TEXT_LENGTH) }} </span>
        <LUBadge variant="outline">
            {{ data.exercise.type === EXERCISE_TYPES.TASK ? 'Задача' : 'Тест' }}
        </LUBadge>
        <LUBadge v-if="data.commented" variant="default">Прокомментирован</LUBadge>
    </div>
</template>

<script setup lang="ts">
import { MAX_TEXT_LENGTH } from '@common/consts/configProjects.ts';
import { EXERCISE_TYPES } from '@common/consts/exerciseTypes.ts';
import type { ExerciseHistory } from '@common/types/exerciseHistory.ts';
import { truncateText } from '@lib/utils.ts';
import { LUBadge } from '@lu';

defineProps<{
    data: ExerciseHistory;
}>();
</script>
