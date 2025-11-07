import type { Competency } from '@common/types/competency/competency.ts';
import type { CompetencyGroup } from '@common/types/competencyGroup/competencyGroup.ts';
import type { Exercise } from '@common/types/exercise/exercise.ts';
import type { Skill } from '@common/types/skill/skills.ts';
import type { Ref } from 'vue';

export interface Breadcrumb {
    name: string;
    path?: string;
}

export interface UseBrowseViewArgs {
    selectedGroupId: Ref<string | null>;
    selectedCompetencyId: Ref<string | null>;
    selectedSkillId: Ref<string | null>;
    competencyGroups: Ref<CompetencyGroup[]>;
    competencies: Ref<Competency[]>;
    skills: Ref<Skill[]>;
    exercises: Ref<Exercise[]>;
}

export interface UseBrowseBreadcrumbsArgs {
    selectedGroupId: Ref<string | null>;
    selectedCompetencyId: Ref<string | null>;
    selectedSkillId: Ref<string | null>;
}
