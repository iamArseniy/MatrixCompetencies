import type { TestExercise } from '@common/types/exercise/exercise.ts';
import type { Meta } from '@common/types/util/meta.ts';

export type TasksResponse = {
    items: TestExercise[];
    meta: Meta;
};