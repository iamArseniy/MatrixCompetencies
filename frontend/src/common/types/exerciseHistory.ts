import type { ExerciseStatusHistory } from '@common/consts/exerciseStatusHistory.ts';
import type { ExerciseType } from '@common/consts/exerciseTypes.ts';

export interface ExerciseHistory {
    id: number;
    startedAt: Date;
    endedAt: Date;
    status: ExerciseStatusHistory;
    exercise: {
        id: number;
        name: string;
        type: ExerciseType;
    };
    commented?: boolean;
    resultScore: number;
}
