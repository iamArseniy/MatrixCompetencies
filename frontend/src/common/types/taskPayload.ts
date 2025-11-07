import type { TaskQuestion } from '@common/types/exercise/question.ts';

export interface TaskPayload {
    id?: number;
    name: string;
    description: string;
    type: string;
    skillId: number;
    creator_user_id?: number;
    previousVersionExerciseId?: number;
    questions?: {
        task_question: TaskQuestion;
    };
    published: boolean;
}
