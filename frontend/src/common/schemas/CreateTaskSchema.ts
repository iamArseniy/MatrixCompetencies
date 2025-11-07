import { toTypedSchema } from '@vee-validate/zod';
import * as z from 'zod';

export const createTaskSchema = toTypedSchema(
    z.object({
        name: z
            .string('Название не должно быть пустым')
            .nonempty('Введите название')
            .min(2, 'Минимальная длина названия 2 символа')
            .max(256, 'Название слишком длинное'),
        task: z.string('Условие не должно быть пустым').nonempty('Введите условие'),
        description: z.string().optional(),
        recommendation: z.string().optional(),
    })
);
