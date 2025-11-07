import { toTypedSchema } from '@vee-validate/zod';
import * as z from 'zod';

export const departmentSchema = toTypedSchema(
    z.object({
        name: z.string().min(1, 'Название не может быть пустым'),
        description: z.string().optional(),
        lead_id: z.string().min(1, 'Выберите руководителя'),
        competency_groups: z.array(z.number()).optional(),
        users: z.array(z.number()).optional(),
    })
);
