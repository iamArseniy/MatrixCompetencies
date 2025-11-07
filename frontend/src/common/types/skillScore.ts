import type { SkillWithDynamics } from '@common/types/skill/skills.ts';
import type { Test } from '@common/types/test.ts';

export interface SkillScore {
    id: number;
    score?: number; // это автоматическая оценка
    skill: SkillWithDynamics;
    comment?: string;
    userScore?: number;
    leadScore?: number;
    results?: Test[];
    status?: 'Подтверждено' | 'Ожидает подтверждения';
}
