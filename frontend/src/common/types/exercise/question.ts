import type { AnswerOption } from '@/common/types/exercise/answerOption.ts';

export interface QuestionBase {
    id: number;
    text: string;
    hint?: string;
    image?: string;
    count_rights?: number;
    countRights?: number;
    skill?: {
        id: number;
        name: string;
    };
    skill_id?: number;
}

export interface TestQuestion extends QuestionBase {
    id: number;
    type: 'RADIO' | 'CHECKBOX' | 'INPUT';
    answerOptions: AnswerOption[];
}

export interface TaskQuestion extends QuestionBase {
    name: string;
}
