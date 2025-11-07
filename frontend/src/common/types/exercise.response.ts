import type { Meta } from '@common/types/util/meta.ts';
import type { TestExercise, TaskExercise } from '@common/types/exercise/exercise.ts';
export type ExercisesResponse = {
    items: TestExercise[] | TaskExercise;
    meta: Meta;
};