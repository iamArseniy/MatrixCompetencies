<template>
    <div class="flex flex-col gap-9 md:m-10 m-5">
        <div class="flex flex-col gap-6">
            <CompetenciesCrumb :crumbs="breadcrumbs" />
            <div v-if="!isLoading">
                <LUSelect v-model="selectedGroupId">
                    <LUSelectTrigger class="w-[304px]">
                        <LUSelectValue placeholder="Выберите группу компетенций" class="text-lg" />
                    </LUSelectTrigger>
                    <LUSelectContent>
                        <LUSelectGroup>
                            <LUSelectItem
                                v-for="group in browseStore.competencyGroups"
                                :key="group.id"
                                :value="String(group.id)"
                                class="text-lg"
                            >
                                {{ group.name }}
                            </LUSelectItem>
                        </LUSelectGroup>
                    </LUSelectContent>
                </LUSelect>
            </div>
        </div>
        <div v-if="isLoading" class="flex flex-col gap-4">
            <LUSkeleton class="h-10 w-[304px] mb-4" />
            <LUSkeleton class="h-8 w-1/4" />
            <div class="mt-4 flex flex-row flex-wrap justify-center gap-8 lg:justify-start">
                <LUSkeleton v-for="i in 6" :key="i" class="h-[300px] w-[300px]" />
            </div>
        </div>

        <div v-else-if="selectedGroupId">
            <component
                :is="contentView.component"
                v-if="contentView.hasData"
                :title="contentView.title"
                :cards="contentView.cards"
                @card-click="handleItemClick"
            />
            <div v-else class="text-center text-muted-foreground">{{ contentView.noDataText }}</div>
        </div>
    </div>
</template>
<script setup lang="ts">
import type { ExerciseStatusType } from '@common/types/exerciseStatus';
import CompetenciesCrumb from '@components/competencies/CompetenciesCrumb.vue';
import { useBrowseBreadcrumbs } from '@composables/useBrowseBreadcrumbs';
import { useBrowseView } from '@composables/useBrowseView';
import {
    LUSelect,
    LUSelectContent,
    LUSelectGroup,
    LUSelectItem,
    LUSelectTrigger,
    LUSelectValue,
    LUSkeleton,
} from '@lu';
import { computed, onMounted, ref, watch } from 'vue';
import { useRoute, useRouter } from 'vue-router';

import { useBrowseStore } from '@/store/BrowseStore';
import { useExerciseStore } from '@/store/ExerciseStore';

const route = useRoute();
const router = useRouter();

const browseStore = useBrowseStore();
const exerciseStore = useExerciseStore();

const selectedGroupId = ref<string | null>(null);
const selectedCompetencyId = ref<string | null>(null);
const selectedSkillId = ref<string | null>(null);

const isLoading = computed(() => browseStore.isLoading || exerciseStore.isLoading);

onMounted(() => {
    browseStore.fetchAllBrowseData();
});

watch(selectedGroupId, (newId, oldId) => {
    if (newId && newId !== oldId && newId !== route.params.groupId) {
        router.push({ path: `/browse/${newId}` });
    }
});

watch(
    () => route.params,
    (newParams) => {
        selectedGroupId.value = (newParams.groupId as string) || null;
        selectedCompetencyId.value = (newParams.competencyId as string) || null;
        selectedSkillId.value = (newParams.skillId as string) || null;

        if (selectedSkillId.value) {
            exerciseStore.fetchUserExercisesBySkillId(Number(selectedSkillId.value));
        }
    },
    {
        immediate: true,
        deep: true,
    }
);

const { breadcrumbs } = useBrowseBreadcrumbs({
    selectedGroupId,
    selectedCompetencyId,
    selectedSkillId,
});

const { contentView } = useBrowseView({
    selectedGroupId,
    selectedCompetencyId,
    selectedSkillId,
    competencyGroups: computed(() => browseStore.competencyGroups),
    competencies: computed(() => browseStore.competencies),
    skills: computed(() => browseStore.skills),
    exercises: computed(() => exerciseStore.exercises),
});

const handleItemClick = (item: { id: number; status?: ExerciseStatusType }) => {
    if (selectedSkillId.value) {
        router.push({ name: 'exercise-title', params: { id: item.id } });
    } else if (selectedCompetencyId.value) {
        router.push({ path: `${route.path}/skill/${item.id}` });
    } else if (selectedGroupId.value) {
        router.push({ path: `/browse/${selectedGroupId.value}/competency/${item.id}` });
    }
};
</script>
