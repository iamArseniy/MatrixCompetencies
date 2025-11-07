<template>
    <div class="group-competencies">
        <LUSelect v-if="competencies.length" v-model="selectedGroupId">
            <LUSelectTrigger class="select-trigger">
                <LUSelectValue placeholder="Выберите группу компетенций" class="select-value" />
            </LUSelectTrigger>
            <LUSelectContent>
                <LUSelectGroup>
                    <LUSelectItem v-for="group in competencies" :key="group.id" :value="group.id" class="select-item">
                        {{ group.name }}
                    </LUSelectItem>
                </LUSelectGroup>
            </LUSelectContent>
        </LUSelect>

        <div v-else class="empty-msg">Нет доступных групп компетенций</div>

        <Carousel
            v-if="selectedGroup?.competencies?.length > 0"
            :style="{ maxWidth: carouselWidth + 'px' }"
            class="skills-carousel"
        >
            <CarouselContent>
                <CarouselItem
                    v-for="competency in selectedGroup.competencies"
                    :key="competency.id"
                    class="carousel-item"
                >
                    <div class="item-wrapper">
                        <LUCard
                            class="skill-card"
                            :class="{ selected: selectedCompetencyId === competency.id }"
                            @click="() => selectCompetency(competency.id)"
                        >
                            <LUCardContent class="card-content">
                                <span class="skill-name">{{ competency.name }}</span>
                                <div class="skill-stats">
                                    <span>{{ competency.userCompetencyScores?.[0]?.score ?? '-' }}/10</span>
                                    <span>{{ competency.userCompetencyScores?.[0]?.leadMarkAverage ?? '-' }}/10</span>
                                </div>
                            </LUCardContent>
                        </LUCard>
                    </div>
                </CarouselItem>
            </CarouselContent>
            <CarouselPrevious class="carousel-nav" />
            <CarouselNext class="carousel-nav" />
        </Carousel>

        <div v-else-if="selectedGroup?.competencies?.length === 0" class="empty-msg">
            Нет компетенций для выбранной группы
        </div>
    </div>
</template>

<script setup lang="ts">
import type { CompetencyGroup } from '@common/types/competencyGroup.ts';
import type { Department } from '@common/types/department/department.ts';
import {
    LUCard,
    LUCardContent,
    LUSelect,
    LUSelectContent,
    LUSelectGroup,
    LUSelectItem,
    LUSelectTrigger,
    LUSelectValue,
} from '@lu';
import { useMediaQuery } from '@vueuse/core';
import { computed, ref, watch } from 'vue';

import { Carousel, CarouselContent, CarouselItem, CarouselNext, CarouselPrevious } from '@/components/ui/carousel';

const props = defineProps<{
    department?: Department;
    competencies: CompetencyGroup[];
}>();

const emit = defineEmits(['choice-competency', 'choice-competency-group']);
const selectedCompetencyId = ref<number | null>(null);
const selectedGroupId = ref<number | null>(null);

const selectedGroup = computed(() => {
    return props.competencies.find((g) => g.id === selectedGroupId.value) ?? null;
});
const selectCompetency = (id: number) => {
    selectedCompetencyId.value = id;
    emit('choice-competency', id);
};
watch(
    () => props.competencies,
    (newVal) => {
        if (newVal.length > 0 && selectedGroupId.value === null) {
            selectedGroupId.value = newVal[0].id;

            const firstCompetency = newVal[0].competencies?.[0];
            emit('choice-competency-group', (newVal[0].competencies?.length ?? 0) === 0);

            if (firstCompetency) {
                selectedCompetencyId.value = firstCompetency.id;
                emit('choice-competency', firstCompetency.id);
            }
        }
    },
    { immediate: true }
);

watch(
    () => selectedGroupId.value,
    (newGroupId) => {
        const group = props.competencies.find((g) => g.id === newGroupId);
        emit('choice-competency-group', (group?.competencies?.length ?? 0) === 0);
        const firstCompetency = group?.competencies?.[0];
        if (firstCompetency) {
            selectedCompetencyId.value = firstCompetency.id;
            emit('choice-competency', firstCompetency.id);
        }
    }
);

const isMobile = useMediaQuery('(max-width: 480px)');
const isTablet = useMediaQuery('(min-width: 481px) and (max-width: 768px)');

const carouselWidth = computed(() => {
    const count = selectedGroup.value?.competencies?.length ?? 0;
    let cardWidth = 170;
    if (isTablet.value) cardWidth = 160;
    if (isMobile.value) cardWidth = 115;

    return Math.min(count * cardWidth, cardWidth * 5);
});
</script>

<style scoped>
.group-competencies {
    display: flex;
    flex-direction: column;
    margin-bottom: 10px;
    gap: 8px;
}

.select-trigger {
    margin-left: 44px;
    width: 304px;
    font-size: 18px;
}

.empty-msg {
    margin-left: 44px;
}

.select-value {
    font-size: 18px;
}

.select-item {
    font-size: 18px;
}

.skills-carousel {
    margin-left: 40px;
    display: inline-flex;
}

.carousel-item {
    flex: 0 0 auto;
}

.item-wrapper {
    padding: 3px;
}

.skill-card {
    width: 150px;
    height: 150px;
    display: flex;
    flex-direction: column;
}

.skill-card:hover,
.skill-card.selected {
    box-shadow: 5px 5px rgba(0, 0, 0, 0.1);
}
.skill-card:active {
    position: relative;
    top: 3px;
    transition: ease-in-out;
}

.card-content {
    display: flex;
    flex-direction: column;
    flex-grow: 1;
    padding: 8px;
    gap: 4px;
}

.skill-name {
    font-size: 16px;
    font-weight: 600;
    text-align: center;
    flex-grow: 1;
    display: flex;
    align-items: center;
    justify-content: center;
}

.skill-stats {
    display: flex;
    align-items: center;
    justify-content: space-between;
    font-size: 14px;
}

.carousel-nav {
    width: 40px;
    height: 40px;
    border-radius: 50%;
    background-color: white;
    box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
    display: flex;
    align-items: center;
    justify-content: center;
}

@media (max-width: 1100px) {
    .skills-carousel {
        padding: 0 2px 0 2px;
        width: 80% !important;
    }
}
@media (max-width: 768px) {
    .carousel-nav:first-of-type {
        left: -40px;
    }

    .carousel-nav:last-of-type {
        right: -40px;
    }
}

@media (max-width: 480px) {
    .select-trigger {
        margin-left: 15px;
        width: 180px;
        height: 32px;
        font-size: 14px;
        padding: 0 8px;
    }
    .empty-msg {
        margin-left: 15px;
    }

    .select-value {
        font-size: 14px;
    }

    .select-item {
        font-size: 14px;
        padding: 6px 6px;
    }

    .skills-carousel {
        padding: 0 2px 0 2px;
        width: 80% !important;
    }

    .skill-card {
        width: 105px;
        height: 105px;
    }

    .skill-name {
        font-size: 14px;
        padding: 2px;
    }
}
</style>
