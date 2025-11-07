<template>
    <div class="info">
        <component :is="statusIcon()" :size="20" class="text-muted-foreground" />
    </div>
</template>

<script setup lang="ts">
import type { SkillScore } from '@common/types/skillScore.ts';
import { CircleCheck } from 'lucide-vue-next';
import { Circle } from 'lucide-vue-next';
import { Clock4 } from 'lucide-vue-next';

const props = defineProps<{
    data: SkillScore;
}>();

const statusIcon = () => {
    if (props.data.status === undefined) return Circle;
    else if (props.data.status === 'Подтверждено') return CircleCheck;
    else return Clock4;
};
</script>

<style scoped>
.info {
    display: flex;
    flex-direction: row;
}
</style>
