<template>
    <BaseDialog
        :open="open"
        :text="{
            title: dialogTitle,
            submit: 'Сохранить',
            isCenter: true,
        }"
        :validity-state="{ isValid, isSubmitting, formId }"
    >
        <div v-if="!isAdminLead">
            <RateForm
                :options="selectedItem"
                :form-id="formId"
                :is-disabled="isDisabled"
                @submit="handleSubmit"
                @is-valid="isValid = $event"
            />
        </div>
        <div v-else>
            <AdminRateForm
                :options="selectedItem"
                :form-id="formId"
                :is-disabled="isDisabled"
                @submit="handleSubmit"
                @is-valid="isValid = $event"
            />
        </div>

        <template v-if="isDisabled" #footer>
            <div class="flex flex-col justify-center items-center"></div>
        </template>
    </BaseDialog>
</template>

<script setup lang="ts">
import { StatusScoreEnum } from '@common/consts/statusScore.enum.ts';
import AdminRateForm from '@components/forms/AdminRateForm.vue';
import RateForm from '@components/forms/RateForm.vue';
import useRole from '@composables/useRole.ts';
import { computed, ref } from 'vue';
import { useRouter } from 'vue-router';

import type { SkillScore } from '@/common/types/skillScore.ts';
import BaseDialog from '@/components/dialogs/BaseDialog.vue';

const router = useRouter();
const props = defineProps<{
    open: boolean;
    isSubmitting: boolean;
    selectedItem: SkillScore;
}>();
console.log(props.selectedItem);
const emit = defineEmits<{
    (e: 'submit', score: { score: SkillScore; userId?: number }): void;
}>();

const { isAdminLead } = useRole();
const formId = 'rate-form';
const isValid = ref(false);

const isDisabled = computed(() => {
    return !isAdminLead.value && props.selectedItem?.status === StatusScoreEnum.CONFIRM;
});

const handleSubmit = (score: SkillScore, idFromForm?: number) => {
    console.log('aa', router.currentRoute.value.params.id);
    const userId = idFromForm ?? Number(router.currentRoute.value.params.id) ?? props.selectedItem?.id;
    console.log('in sss - ', userId);
    emit('submit', { score, userId });
};

const dialogTitle = computed(() => {
    return !isAdminLead.value ? getEmployeeDialogTitle(props.selectedItem) : getAdminDialogTitle(props.selectedItem);
});

function getEmployeeDialogTitle(selectedItem: SkillScore) {
    const whatScore = selectedItem.leadScore ?? selectedItem.userScore;
    const baseText = `за навык '${selectedItem.skill.name}'`;

    switch (selectedItem.status) {
        case 'Ожидает подтверждения':
            return `Вы поставили оценку ${baseText}`;
        case 'Подтверждено':
            if (selectedItem.userScore === undefined) {
                return `Оценка ${selectedItem.leadScore}/10 ${baseText} была выставлена`;
            }
            return selectedItem.leadScore === selectedItem.userScore
                ? `Оценка ${whatScore}/10 ${baseText} была подтверждена`
                : `Оценка ${whatScore}/10 ${baseText} была изменена`;
        default:
            return `Оцените знания навыка '${selectedItem.skill.name}'`;
    }
}

function getAdminDialogTitle(selectedItem: SkillScore) {
    const whatScore = selectedItem.leadScore ?? selectedItem.userScore;
    const baseText = `за навык '${selectedItem.skill.name}'`;

    switch (selectedItem.status) {
        case 'Ожидает подтверждения':
            return `Пользователь поставил оценку ${selectedItem.userScore}/10 ${baseText} `;
        case 'Подтверждено':
            if (selectedItem.userScore === undefined) {
                return `Оценка ${selectedItem.leadScore}/10 ${baseText} была выставлена`;
            }
            return selectedItem.leadScore === selectedItem.userScore
                ? `Оценка ${whatScore}/10 ${baseText} была подтверждена`
                : `Оценка ${whatScore}/10 ${baseText} была изменена`;
        default:
            return `Пользователь еще не поставил оценку за навык '${selectedItem.skill.name}'`;
    }
}
</script>
