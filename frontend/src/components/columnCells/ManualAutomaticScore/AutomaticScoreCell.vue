<template>
    <div class="flex items-center justify-left h-1">
        <LUTooltipProvider>
            <LUTooltip>
                <LUTooltipTrigger>{{ data.score !== undefined ? data.score : '-' }}</LUTooltipTrigger>
                <LUTooltipContent>
                    <div>
                        <p v-if="!data.results?.test || data.results.test.length === 0">
                            Информация о тестах отсутствует
                        </p>
                        <p v-for="test in data.results?.test" :key="test.id">{{ test.name }} : {{ test.user_score }}</p>
                    </div>
                </LUTooltipContent>
            </LUTooltip>
        </LUTooltipProvider>
    </div>
</template>

<script setup lang="ts">
import type { SkillScore } from '@common/types/skillScore.ts';
import { LUTooltip, LUTooltipContent, LUTooltipProvider, LUTooltipTrigger } from '@lu';

const props = defineProps<{
    data: SkillScore;
}>();
</script>
