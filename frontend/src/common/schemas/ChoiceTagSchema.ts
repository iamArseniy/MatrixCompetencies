import { toTypedSchema } from '@vee-validate/zod';
import * as z from 'zod';

export const choiceTagSchema = toTypedSchema(
    z.object({
        tag: z.number().min(1, 'Выберите тег прежде чем добавить'),
    })
);
