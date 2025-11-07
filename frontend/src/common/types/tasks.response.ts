import type { TaskExercise } from '@common/types/exercise/exercise.ts';
import type { TaskQuestion } from '@common/types/exercise/question.ts';
import type { ResponseMeta } from '@common/types/util/responseMeta.ts';

export type TasksResponse = {
    items: TaskExercise[] | TaskQuestion[];
    meta: ResponseMeta;
};
