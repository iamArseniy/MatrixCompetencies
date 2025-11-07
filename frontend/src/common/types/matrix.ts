export interface DepartmentHeader {
    departmentName: string;
    leadName: string;
    totalUsersInDepartment: number;
    totalUsersInTable: number;
    totalCompetenciesInDepartment: number;
    totalCompetenciesInTable: number;
}

export interface Skill {
    id: number;
    name: string;
}

export interface Competency {
    id: number;
    name: string;
    skills: Skill[];
}

export interface Score {
    skillId?: number;
    manual: string | number;
    auto: string | number;
    total?: boolean;
}

export interface UserWithScores {
    id: number;
    name: string;
    scores: Score[];
}

export interface DepartmentData {
    header: DepartmentHeader;
    competencies: Competency[];
    users: UserWithScores[];
}

export type MatrixResponse = Record<string, DepartmentData>;
