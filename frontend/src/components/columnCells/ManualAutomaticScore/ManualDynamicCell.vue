<template>
    <div class="flex justify-left items-center h-1">
        <component :is="growIcon()" :size="20" class="text-muted-foreground" />
    </div>
</template>

<script setup lang="ts">
import type { SkillScore } from '@common/types/skillScore.ts';
import { ArrowDown, ArrowUp, Minus } from 'lucide-vue-next';

const props = defineProps<{
    data: SkillScore;
}>();

const growIcon = () => {
    if (props.data.skill.manual_dynamics) return ArrowUp;
    else if (props.data.skill.manual_dynamics === false) return ArrowDown;
    else return Minus;
};
</script>
