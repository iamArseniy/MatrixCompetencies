import { toTypedSchema } from '@vee-validate/zod';
import * as z from 'zod';

export const skillScoreSchema = toTypedSchema(
    z.object({
        score: z.number().refine((val) => val !== undefined),
        comment: z.string().optional(),
    })
);
