<template>
    <form :id="formId" @submit.prevent="submit">
        <div class="user-form">
            <LUFormField v-slot="{ componentField }" name="lastName">
                <LUFormItem class="user-form__item">
                    <LUFormLabel>Фамилия<RequiredIndicator /></LUFormLabel>
                    <LUFormControl>
                        <LUInput v-bind="componentField" type="text" placeholder="Введите фамилию" />
                    </LUFormControl>
                    <LUFormMessage />
                </LUFormItem>
            </LUFormField>

            <LUFormField v-slot="{ componentField }" name="firstName">
                <LUFormItem class="user-form__item">
                    <LUFormLabel>Имя<RequiredIndicator /></LUFormLabel>
                    <LUFormControl>
                        <LUInput v-bind="componentField" type="text" placeholder="Введите имя" />
                    </LUFormControl>
                    <LUFormMessage />
                </LUFormItem>
            </LUFormField>

            <LUFormField v-slot="{ componentField }" name="patronymic">
                <LUFormItem class="user-form__item">
                    <LUFormLabel>Отчество</LUFormLabel>
                    <LUFormControl>
                        <LUInput v-bind="componentField" type="text" placeholder="Введите отчество" />
                    </LUFormControl>
                    <LUFormMessage />
                </LUFormItem>
            </LUFormField>

            <LUFormField v-slot="{ componentField }" name="position">
                <LUFormItem class="user-form__item">
                    <LUFormLabel>Должность<RequiredIndicator /></LUFormLabel>
                    <LUFormControl>
                        <LUInput v-bind="componentField" type="text" placeholder="Введите должность" />
                    </LUFormControl>
                    <LUFormMessage />
                </LUFormItem>
            </LUFormField>

            <LUFormField v-slot="{ componentField }" name="department_id">
                <LUFormItem class="user-form__item">
                    <LUFormLabel>Отдел</LUFormLabel>
                    <LUSelect v-bind="componentField" :disabled="isDepartmentDisabled">
                        <LUFormControl>
                            <LUSelectTrigger>
                                <LUSelectValue placeholder="Выберите отдел" />
                            </LUSelectTrigger>
                        </LUFormControl>
                        <LUSelectContent>
                            <LUSelectGroup>
                                <LUSelectItem value="null">Не выбран</LUSelectItem>
                                <LUSelectItem
                                    v-for="option in options.departments"
                                    :key="option.value"
                                    :value="String(option.value)"
                                >
                                    {{ option.label }}
                                </LUSelectItem>
                            </LUSelectGroup>
                        </LUSelectContent>
                    </LUSelect>
                    <LUFormMessage />
                </LUFormItem>
            </LUFormField>

            <LUFormField v-slot="{ componentField }" name="role">
                <LUFormItem class="user-form__item">
                    <LUFormLabel>Роль<RequiredIndicator /></LUFormLabel>
                    <LUSelect v-bind="componentField">
                        <LUFormControl>
                            <LUSelectTrigger>
                                <LUSelectValue placeholder="Выберите роль" />
                            </LUSelectTrigger>
                        </LUFormControl>
                        <LUSelectContent>
                            <LUSelectGroup>
                                <LUSelectItem
                                    v-for="roleOption in availableRoles"
                                    :key="roleOption"
                                    :value="roleOption"
                                >
                                    {{ roleOption }}
                                </LUSelectItem>
                            </LUSelectGroup>
                        </LUSelectContent>
                    </LUSelect>
                    <LUFormMessage />
                </LUFormItem>
            </LUFormField>

            <LUFormField v-slot="{ componentField }" name="email">
                <LUFormItem class="user-form__item">
                    <LUFormLabel>Почта<RequiredIndicator /></LUFormLabel>
                    <LUFormControl>
                        <LUInput
                            v-bind="componentField"
                            type="email"
                            placeholder="example@mail.com"
                            :disabled="isEditMode"
                        />
                    </LUFormControl>
                    <LUFormMessage />
                </LUFormItem>
            </LUFormField>

            <LUFormField v-if="!isEditMode" v-slot="{ componentField }" name="password">
                <LUFormItem>
                    <LUFormLabel>Пароль<RequiredIndicator /></LUFormLabel>
                    <div class="flex items-center gap-2">
                        <LUFormControl>
                            <LUInput
                                v-bind="componentField"
                                type="text"
                                placeholder="Пароль"
                                class="flex-grow"
                                readonly
                            />
                        </LUFormControl>
                        <LUButton type="button" :disabled="isGeneratingPassword" @click="handleGeneratePassword">
                            <KeyRound class="mr-2 h-4 w-4" />
                            <span v-if="isGeneratingPassword">Генерация...</span>
                            <span v-else>Сгенерировать</span>
                        </LUButton>
                    </div>
                    <LUFormMessage />
                </LUFormItem>
            </LUFormField>
        </div>
    </form>
</template>

<script setup lang="ts">
import { roleToDisplayMap, userRoles } from '@common/types/roles.enum.ts';
import type { SelectOption } from '@common/types/util/selectOptions';
import RequiredIndicator from '@components/RequiredIndicator.vue';
import {
    LUButton,
    LUFormControl,
    LUFormField,
    LUFormItem,
    LUFormLabel,
    LUFormMessage,
    LUInput,
    LUSelect,
    LUSelectContent,
    LUSelectGroup,
    LUSelectItem,
    LUSelectTrigger,
    LUSelectValue,
} from '@lu';
import { KeyRound } from 'lucide-vue-next';
import { useForm } from 'vee-validate';
import { computed, ref, watch, watchEffect } from 'vue';

import { createUserSchema, updateUserSchema } from '@/common/schemas/UserSchema';
import type { User, UserFormValues } from '@/common/types/user/user';

const props = defineProps<{
    initialData?: User | null;
    formId: string;
    options: {
        departments: SelectOption[];
        onGeneratePassword?: () => Promise<string | null>;
    };
    serverError?: string;
}>();

const emit = defineEmits<{
    submit: [payload: any];
    'is-valid': [validity: boolean];
}>();

const isEditMode = computed(() => !!props.initialData);
const isGeneratingPassword = ref(false);

const availableRoles = computed(() => {
    return userRoles.filter((role) => role !== 'Тимлид');
});

const validationSchema = computed(() => (isEditMode.value ? updateUserSchema : createUserSchema));

const getDisplayRole = (userRole?: string): string => {
    if (!userRole) return '';
    return roleToDisplayMap[userRole as keyof typeof roleToDisplayMap] || '';
};

const { handleSubmit, meta, setFieldValue, values, setFieldError, errors } = useForm<UserFormValues>({
    validationSchema: validationSchema,
    initialValues: {
        lastName: props.initialData?.lastName ?? '',
        firstName: props.initialData?.firstName ?? '',
        patronymic: props.initialData?.patronymic ?? '',
        position: props.initialData?.position ?? '',
        role: props.initialData?.roles?.[0] ? getDisplayRole(props.initialData.roles[0]) : '',
        email: props.initialData?.email ?? '',
        password: '',
        department_id: props.initialData?.department?.id ? String(props.initialData.department.id) : 'null',
    },
});

watchEffect(() => {
    if (props.serverError && !errors.value.email) {
        setFieldError('email', 'Пользователь с таким email уже существует');
    }
});

const isDepartmentDisabled = computed(() => {
    return values.role === 'Админ' || values.role === 'Тимлид';
});

const submit = handleSubmit((formValues) => {
    emit('submit', { ...formValues, id: props.initialData?.id });
});

const handleGeneratePassword = async () => {
    if (!props.options.onGeneratePassword) return;

    isGeneratingPassword.value = true;
    try {
        const newPassword = await props.options.onGeneratePassword();
        if (newPassword) {
            setFieldValue('password', newPassword);
        }
    } catch (error) {
        console.error('Failed to trigger password generation:', error);
    }
    isGeneratingPassword.value = false;
};

watch(
    () => values.role,
    (newRole) => {
        if (newRole === 'Админ') {
            setFieldValue('department_id', 'null');
        }
    }
);

watch(
    () => meta.value.valid,
    (isValid) => {
        emit('is-valid', isValid);
    },
    { immediate: true }
);
</script>

<style lang="scss" scoped>
.user-form {
    display: flex;
    flex-direction: column;
    gap: 1rem;

    &__item {
        display: flex;
        flex-direction: column;
        gap: 0.5rem;
    }
}
</style>
