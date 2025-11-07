import type { ExerciseBase } from '@common/types/exercise/exercise.ts';
import type { TaskResponse, TestResponse } from '@common/types/exercise/exerciseResponse.ts';
import type { TaskQuestion, TestQuestion } from '@common/types/exercise/question.ts';
import type { User } from '@common/types/user/user.ts';

export interface ExerciseRun extends ExerciseBase {
    exercise_run_id: number;
    startedAt: Date;
    endedAt?: Date;
    status: 'INCOMPLETED' | 'INREVIEW' | 'COMPLETED';
    employee: User;
    resultScore: number;
    user_id: number;
    exercise_id: number;
    creator_name: string;
    testQuestions: TestQuestion[];
    taskQuestions: TaskQuestion[];
    responses: TestResponse[];
    taskResponses: TaskResponse[];
    maxScore: number;
}
