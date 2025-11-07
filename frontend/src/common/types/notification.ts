import type { Meta } from '@common/types/util/meta.ts';
import type { ResponseMeta } from '@common/types/util/responseMeta.ts';

export interface Notification {
    id: number;
    message: string;
    entityType: 'Задача' | 'Тест';
    date: string;
}

export interface Employee {
    id: number;
    firstName: string;
    lastName: string;
    patronymic: string;
    email: string;
    image: string | null;
}

export interface ExerciseRun {
    id: number;
    status: string;
}

export interface Skill {
    id: number;
    name: string;
}

export interface ExerciseNotificationTest {
    id: number;
    endedAt: string;
    employee: Employee;
    exerciseRun: ExerciseRun;
    exerciseType: string;
    exerciseName: string;
    skill: Skill;
}

export interface ExerciseNotificationTask {
    id: number;
    endedAt: string;
    status: string;
    employee: Employee;
    exerciseType: string;
    exerciseName: string;
    skill: Skill;
}

export interface ExerciseNotificationResponse {
    items: (ExerciseNotificationTest | ExerciseNotificationTask)[];
    meta: ResponseMeta;
}
