import { toTypedSchema } from '@vee-validate/zod';
import * as z from 'zod';

export const tagSchema = toTypedSchema(
    z.object({
        name: z.string().min(1, 'Название тега не может быть пустым'),
        description: z.string().optional(),
    })
);
