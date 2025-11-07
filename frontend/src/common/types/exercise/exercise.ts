import type { EXERCISE_TYPES } from '@common/consts/exerciseTypes.ts';
import type { ExerciseRun } from '@common/types/exercise/exerciseRun.ts';

import type { TaskQuestion, TestQuestion } from '@/common/types/exercise/question.ts';

export interface ExerciseBase {
    id: number;
    name: string;
    description: string;
    maxScore: number;
    skill: {
        id: number;
        name: string;
    };
    creator_name: string;
    creator_surname: string;
    status: 'NOT_BEGUN' | 'INCOMPLETED' | 'COMPLETED' | 'INREVIEW';
    latestRun?: ExerciseRun;
    published?: boolean;
}
export interface TestExercise extends ExerciseBase {
    type: typeof EXERCISE_TYPES.TEST;
    testQuestions: TestQuestion[];
}

export interface TaskExercise extends ExerciseBase {
    type: typeof EXERCISE_TYPES.TASK;
    taskQuestions: TaskQuestion[];
}

export interface ExerciseSkill {
    id: number;
    name: string;
}

export type Exercise = TestExercise | TaskExercise;
