<template>
    <div class="flex justify-left items-center h-1">
        {{ score }}
    </div>
</template>

<script setup lang="ts">
import type { SkillScore } from '@common/types/skillScore.ts';
import { computed } from 'vue';

const props = defineProps<{
    data: SkillScore;
}>();

const score = computed(() => {
    if (props.data.leadScore) return props.data.leadScore;
    else if (props.data.userScore === undefined) return '-';
    return props.data.userScore;
});
</script>
