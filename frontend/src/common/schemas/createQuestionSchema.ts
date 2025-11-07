import { toTypedSchema } from '@vee-validate/zod';
import * as z from 'zod';

export const createQuestionSchema = toTypedSchema(
    z.object({
        body: z
            .string("Введите вопрос")
            .nonempty("Введите вопрос")
            .min(2, 'Вопрос слишком короткий')
    })
);