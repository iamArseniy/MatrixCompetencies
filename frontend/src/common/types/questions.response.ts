import type { TestQuestion } from '@common/types/exercise/question.ts';
import type { ResponseMeta } from '@common/types/util/responseMeta.ts';

export type QuestionsResponse = {
    items: TestQuestion[];
    meta: ResponseMeta;
};
