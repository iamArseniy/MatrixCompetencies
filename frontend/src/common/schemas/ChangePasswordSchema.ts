import { toTypedSchema } from '@vee-validate/zod';
import * as z from 'zod';

export const ChangePasswordSchema = toTypedSchema(
    z
        .object({
            password: z
                .string('Пароль не может быть пустым')
                .min(10, 'Минимальная длина пароля 10 символов')
                .max(20, 'Максимальная длина пароля 20 символов'),
            confirmPassword: z
                .string('Пароль не может быть пустым')
                .min(10, 'Минимальная длина пароля 10 символов')
                .max(20, 'Максимальная длина пароля 20 символов'),
        })
        .refine((data) => data.password === data.confirmPassword, {
            message: 'Пароли не совпадают',
            path: ['confirmPassword'],
        })
);
