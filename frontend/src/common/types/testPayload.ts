import type { TestQuestion } from '@common/types/exercise/question.ts';

export interface TestPayload {
    id?: number;
    name: string;
    description: string;
    type: string;
    skill_id: number;
    creator_user_id?: number;
    previousVersionExerciseId?: number;
    questions?: {
        new_questions: TestQuestion[];
    };
    published: boolean;
}
