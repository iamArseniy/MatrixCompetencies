import { toTypedSchema } from '@vee-validate/zod';
import * as z from 'zod';

export const adminSkillSchema = toTypedSchema(
    z.object({
        name: z.string().min(1, 'Название обязательно для заполнения'),
        description: z.string().nullable().optional(),
        competencyId: z.coerce.number().min(1, 'Компетенция обязательна для выбора'),
        priority: z.coerce.number().min(1, 'Приоритет обязателен для выбора'),
        exercises: z.array(z.number()).optional(),
    })
);
