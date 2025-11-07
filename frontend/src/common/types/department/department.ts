import type { IUser } from '@common/types/IUser.ts';
import type { CompetencyGroup } from '@common/types/competencyGroup/competencyGroup.ts';

export interface Department {
    id: number;
    name: string;
    description?: string;
    users?: IUser[];
    lead?: IUser;
    usersCount?: number;
    departmentCompetencyGroups?: CompetencyGroup[];
}

export type DepartmentUpdatePayload = {
    id: number;
    name: string;
    description?: string;
    lead_id?: string;
    users?: number[];
    competency_groups?: number[];
};

export type DepartmentInfo = {
    id: number;
    name: string;
};
