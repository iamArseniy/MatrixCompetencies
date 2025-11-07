import type { ResponseMeta } from '@common/types/util/responseMeta.ts';

export type GradingStatus = 'Ожидает подтверждения' | 'Подтверждено';

export interface GradingNotification {
    id: number;
    message: string;
    status: GradingStatus;
    userScore: number;
    leadScore: number;
    date: string;
    skill: Skill;
    comment: string;
}
export interface User {
    id: number;
    firstName: string;
    lastName: string;
    patronymic: string;
}

export interface Skill {
    id: number;
    name: string;
}

export interface GradeNotificationData {
    id: number;
    user: User;
    skill: Skill;
    score: number;
    userMark: number;
    userMarkSetAt: string;
    leadMark: number;
    LeadMarkComment: string;
    isUserMarkAccepted: boolean;
}

export interface GradeNotificationResponse {
    items: GradeNotificationData[];
    meta: ResponseMeta;
}
