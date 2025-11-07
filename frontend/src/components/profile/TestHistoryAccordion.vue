<template>
    <div class="history-container">
        <LUAccordion type="single" collapsible class="accordion">
            <LUAccordionItem value="tags">
                <div class="accordion-header">
                    <LUAccordionTrigger class="flex items-center gap-8">
                        <span class="accordion-title">История прохождения</span>
                    </LUAccordionTrigger>
                </div>
                <LUAccordionContent class="accordion-content">
                    <ExersiseHistoryTable :data="props.data" />
                </LUAccordionContent>
            </LUAccordionItem>
        </LUAccordion>
    </div>
</template>

<script setup lang="ts">
import type { ExerciseHistory } from '@common/types/exerciseHistory.ts';
import ExersiseHistoryTable from '@components/ExersiseHistoryTable.vue';
import { LUAccordion, LUAccordionContent, LUAccordionItem, LUAccordionTrigger } from '@lu';

const props = defineProps<{
    data: ExerciseHistory[];
}>();
</script>

<style scoped>
.history-container {
    display: flex;
    align-items: center;
    margin-left: 48px;
    width: 100%;
}
.accordion {
    width: 95%;
}

.accordion-header {
    display: flex;
    align-items: center;
}

.accordion-title {
    font-size: 18px;
    font-weight: 500;
}

.accordion-content {
    padding-top: 0;
}

@media (max-width: 801px) {
    .history-container {
        margin-left: 5px;
    }
}
</style>
