import type { Exercise } from '@common/types/exercise/exercise.ts';
import type { Meta } from '@common/types/util/meta.ts';
import type { ResponseMeta } from '@common/types/util/responseMeta.ts';

export interface Skill {
    id: number;
    name: string;
    description?: string;
    priority?: number;
    competency?: { id: number; name: string };
    competencyId?: number;
    exercises?: Exercise[];
}

export interface SkillCreatePayload {
    name: string;
    description?: string;
    priority: number;
    competencyId: number;
}

export interface SkillUpdatePayload {
    name?: string;
    description?: string;
    priority?: number;
}

export type AllSkillsResponse = {
    items: Skill[];
    meta: Meta;
};

export interface SkillWithDynamics {
    id: number;
    name: string;
    dynamics?: boolean | null;
    manual_dynamics?: boolean | undefined;
}
