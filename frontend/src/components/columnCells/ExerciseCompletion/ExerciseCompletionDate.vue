<template>
    <div class="flex justify-left items-center gap-2 h-7">
        {{ data.startedAt.toString().slice(0, 10) }}
    </div>
</template>

<script setup lang="ts">
import type { ExerciseHistory } from '@common/types/exerciseHistory.ts';

const props = defineProps<{
    data: ExerciseHistory;
}>();
</script>
