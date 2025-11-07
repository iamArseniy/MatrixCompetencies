import { HARD, SOFT } from '@common/consts/skills.ts';
import { toTypedSchema } from '@vee-validate/zod';
import * as z from 'zod';

export const competencySchema = toTypedSchema(
    z.object({
        name: z.string('Название не может быть пустым').min(1, 'Название не может быть пустым'),
        type: z.enum([HARD, SOFT], { required_error: 'Тип обязателен для выбора' }),
        description: z.string('').optional(),
        competency_group_id: z.string().min(1, 'Группа обязательна для выбора'),
        skills: z.array(z.number()).optional(),
    })
);
