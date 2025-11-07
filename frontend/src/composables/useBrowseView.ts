import type { UseBrowseViewArgs } from '@common/types/breadcrumb.ts';
import CardsTitles from '@components/cards/CardsTitles.vue';
import ExerciseCardsTitles from '@components/cards/ExerciseCardsTitles.vue';
import { computed } from 'vue';

export function useBrowseView({
    selectedGroupId,
    selectedCompetencyId,
    selectedSkillId,
    competencies,
    skills,
    exercises,
}: UseBrowseViewArgs) {
    const competenciesForGroup = computed(() => {
        if (!selectedGroupId.value) return [];
        return competencies.value.filter((c) => c.competencyGroup?.id === Number(selectedGroupId.value));
    });

    const skillsForCompetency = computed(() => {
        if (!selectedCompetencyId.value) return [];
        return skills.value.filter((s) => s.competency?.id === Number(selectedCompetencyId.value));
    });

    const contentView = computed(() => {
        if (selectedSkillId.value) {
            const cards = exercises.value.map((ex: any) => ({
                ...ex,
                status: ex.status,
                description: ex.description ?? 'Нет описания',
            }));
            return {
                component: ExerciseCardsTitles,
                title: 'Упражнения',
                cards,
                hasData: cards.length > 0,
                noDataText: 'У этого навыка нет упражнений.',
            };
        }
        if (selectedCompetencyId.value) {
            const cards = skillsForCompetency.value.map((s) => ({
                ...s,
                description: `Приоритет: ${s.priority ?? 'не указан'}`,
            }));
            return {
                component: CardsTitles,
                title: 'Навыки',
                cards,
                hasData: cards.length > 0,
                noDataText: 'В этой компетенции нет навыков.',
            };
        }
        if (selectedGroupId.value) {
            const cards = competenciesForGroup.value.map((c) => ({ ...c, description: c.type }));
            return {
                component: CardsTitles,
                title: 'Компетенции',
                cards,
                hasData: cards.length > 0,
                noDataText: 'В этой группе нет компетенций.',
            };
        }
        return { component: null, title: '', cards: [], hasData: false, noDataText: '' };
    });

    return { contentView };
}
