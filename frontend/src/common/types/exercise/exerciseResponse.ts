import type { TaskQuestion, TestQuestion } from '@common/types/exercise/question.ts';

export interface TestResponse {
    score: number;
    testQuestion: TestQuestion;
}

export interface TaskResponse {
    score: number;
    taskQuestion: TaskQuestion;
    userAnswer: string;
    comment?: string;
}
