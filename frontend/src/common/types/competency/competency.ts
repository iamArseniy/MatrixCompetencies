import type { Skill } from '@common/types/skill/admin/skills.ts';
import type { CompetencyGroup } from '@common/types/competencyGroup/competencyGroup.ts';

export type CompetencyType = 'SOFT' | 'HARD';

export interface Competency {
    id: number;
    name: string;
    description?: string;
    type: CompetencyType;
    skills?: Skill[];
    competencyGroup?: CompetencyGroup;
    userCompetencyScores?: {
        score?: number;
        leadMarkAverage?: number;
    }[];
}