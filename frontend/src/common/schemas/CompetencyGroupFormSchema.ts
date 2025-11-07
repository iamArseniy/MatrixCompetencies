import { toTypedSchema } from '@vee-validate/zod';
import * as z from 'zod';

export const competencyGroupSchema = toTypedSchema(
    z.object({
        name: z.string('Название не может быть пустым').min(1, 'Название не может быть пустым'),
        description: z.string().optional(),
        departments: z.array(z.number()).optional(),
        competencies: z.array(z.number()).optional(),
    })
);
