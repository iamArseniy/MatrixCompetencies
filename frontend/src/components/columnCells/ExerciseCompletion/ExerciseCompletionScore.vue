<template>
    <div class="flex justify-left items-center gap-2 h-7">
        {{ data.resultScore !== null ? data.resultScore : '-' }}
    </div>
</template>

<script setup lang="ts">
import type { ExerciseHistory } from '@common/types/exerciseHistory.ts';

const props = defineProps<{
    data: ExerciseHistory;
}>();
</script>
