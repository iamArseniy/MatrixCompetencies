<template>
    <div class="flex justify-left items-center gap-2 h-7">
        <component :is="statusIcon()" class="text-muted-foreground w-5 h-5" />
        {{ status }}
    </div>
</template>

<script setup lang="ts">
import { ExerciseStatusHistory } from '@common/consts/exerciseStatusHistory.ts';
import type { ExerciseHistory } from '@common/types/exerciseHistory.ts';
import { Circle, CircleCheck, Clock2 } from 'lucide-vue-next';
import { computed } from 'vue';

const props = defineProps<{
    data: ExerciseHistory;
}>();

const statusIcon = () => {
    if (props.data.status === ExerciseStatusHistory.COMPLETED) return CircleCheck;
    if (props.data.status === ExerciseStatusHistory.INCOMPLETED) return Circle;
    else return Clock2;
};

const status = computed(() => {
    return props.data.status === ExerciseStatusHistory.COMPLETED
        ? 'Пройден'
        : props.data.status === ExerciseStatusHistory.INCOMPLETED
          ? 'В процессе'
          : 'На проверке';
});
</script>
