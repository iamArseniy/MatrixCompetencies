<template>
    <div class="flex justify-left items-center h-1 font-medium">
        {{ data.skill.name }}
    </div>
</template>

<script setup lang="ts">
import type { SkillScore } from '@common/types/skillScore.ts';

defineProps<{
    data: SkillScore;
}>();
</script>
