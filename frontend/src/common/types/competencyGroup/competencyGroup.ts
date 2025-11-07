import type { Competency } from '@common/types/competency/competency.ts';
import type { DepartmentInfo } from '@common/types/department/department.ts';

export interface CompetencyGroup {
    id: number;
    name: string;
    description?: string;
    competencies?: Competency[];
    departments?: DepartmentInfo[];
}

export type CompetencyGroupUpdatePayload = {
    name: string;
    description?: string;
    departments?: number[];
};
export type CompetencyGroupFormPayload = CompetencyGroupUpdatePayload & {
    id: number;
    competencies?: number[];
};
