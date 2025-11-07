<template>
    <div class="tabs-scores">
        <LUTabs default-value="testsScore">
            <LUTabsList class="tabs-scores__list">
                <LUTabsTrigger value="testsScore" class="tabs-scores__trigger">Автоматические оценки</LUTabsTrigger>
                <LUTabsTrigger value="skillsScore" class="tabs-scores__trigger">Ручные оценки</LUTabsTrigger>
            </LUTabsList>
            <LUTabsContent value="testsScore">
                <TableLayout
                    :data="props.data"
                    :columns="AutomaticSkillsColumns"
                    :layout-config="layoutConfig"
                    :is-submitting="isSubmitting"
                    class="tabs-scores__table"
                />
            </LUTabsContent>
            <LUTabsContent value="skillsScore">
                <TableLayout
                    :data="props.data"
                    :columns="ManualSkillsColumns"
                    :layout-config="layoutConfig"
                    :is-submitting="isSubmitting"
                    :dialog-config="dialogConfig"
                    class="tabs-scores__table"
                />
            </LUTabsContent>
        </LUTabs>
    </div>
</template>

<script setup lang="ts">
import { LUTabs, LUTabsContent, LUTabsList, LUTabsTrigger } from '@lu';

import { AutomaticSkillsColumns } from '@/common/columns/user/AutomaticSkillsColumns.ts';
import { ManualSkillsColumns } from '@/common/columns/user/ManualSkillsColumns.ts';
import type { SkillScore } from '@/common/types/skillScore.ts';
import type { DialogConfig } from '@/common/types/table/dialogConfig.ts';
import TableLayout from '@/components/tables/TableLayout.vue';

const props = defineProps<{
    isSubmitting?: boolean;
    data: SkillScore[];
}>();

const dialogConfig: DialogConfig = {
    'cell-click': 'rateSkill',
};

const layoutConfig = {
    title: '',
    createButtonText: '',
    showFilterButton: false,
    hideHeader: true,
    hideFooter: true,
};
</script>

<style scoped>
.tabs-scores__table {
    width: 420px;
    padding: 15px 0 15px 0;
    max-height: 420px;
}

.tabs-scores__list {
    display: grid;
    width: 420px;
    grid-template-columns: repeat(2, minmax(0, 1fr));
}

@media (max-width: 480px) {
    .tabs-scores__trigger {
        font-size: 13px;
        padding: 4px 8px;
        height: 28px;
    }
    .tabs-scores__list {
        width: 100%;
    }
    .tabs-scores__table {
        width: 100%;
    }
}
</style>
