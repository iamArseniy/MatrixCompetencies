import { toTypedSchema } from '@vee-validate/zod';
import * as z from 'zod';

import { userRoles } from '@/common/types/roles.enum';

const UserSchema = z.object({
    lastName: z.string().min(1, 'Фамилия обязательна для заполнения'),
    firstName: z.string().min(1, 'Имя обязательно для заполнения'),
    patronymic: z.string().optional(),
    position: z.string().min(1, 'Должность обязательна для заполнения'),
    department_id: z.string().nullable().optional(),
    role: z.enum(userRoles, {
        required_error: 'Роль обязательна для выбора',
    }),

    // eslint-disable-next-line @typescript-eslint/no-deprecated
    email: z.string().email('Введите корректный email'),
    password: z.string().min(1, 'Пароль обязателен для заполнения'),
});

export const createUserSchema = toTypedSchema(UserSchema);

export const updateUserSchema = toTypedSchema(
    UserSchema.omit({
        password: true,
        email: true,
    })
);
