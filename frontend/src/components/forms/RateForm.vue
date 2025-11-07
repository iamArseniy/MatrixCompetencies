<template>
    <form :id="formId" :options="options" @submit.prevent="handleSubmit">
        <slot name="header" />

        <div v-if="!hideSlider" class="rate_container">
            <LUFormField v-slot="{ componentField }" name="score">
                <RateSlider v-bind="componentField" v-model="currentScore" :dis="isDisabled" type="score" />
            </LUFormField>

            <LUFormField v-if="!hideComment" v-slot="{ componentField }" name="comment">
                <LUTextarea v-bind="componentField" :disabled="isDisabled" placeholder="Можете оставить комментарий" />
            </LUFormField>
        </div>
    </form>
</template>

<script setup lang="ts">
import { LUFormField, LUTextarea } from '@lu';
import { useForm } from 'vee-validate';
import { computed, ref, watch } from 'vue';

import { skillScoreSchema } from '@/common/schemas/SkillScoreSchema.ts';
import type { SkillScore } from '@/common/types/skillScore.ts';
import RateSlider from '@/components/RateSlider.vue';
import { useAuthStore } from '@/store/AuthStore.ts';

const props = defineProps<{
    options: SkillScore;
    formId: string;
    isDisabled?: boolean;
    isAdmin?: boolean;
    hideSlider?: boolean;
}>();

const emit = defineEmits<{
    submit: [score: SkillScore, userId: number];
    'is-valid': [validity: boolean];
}>();
const authStore = useAuthStore();
const form = useForm({
    validationSchema: skillScoreSchema,
    initialValues: {
        score: props.options?.leadScore ?? props.options?.userScore,
        comment: props.options?.comment,
    },
});
const currentScore = ref<number>(props.options?.leadScore ?? props.options?.userScore ?? 0);

const handleSubmit = form.handleSubmit((formValues) => {
    emit(
        'submit',
        {
            id: props.options.skill.id,
            skill: props.options.skill,
            comment: formValues.comment,
            userScore: props.isAdmin ? props.options?.userScore : formValues.score,
            leadScore: props.isAdmin ? formValues.score : props.options?.leadScore,
        },
        authStore.user.id
    );
});

const hideComment = computed(() => {
    return !(props.options.comment ?? props.isAdmin);
});

watch(
    () => form.meta.value.valid,
    (newState) => emit('is-valid', newState),
    { immediate: true }
);
</script>

<style scoped>
.rate_container {
    display: flex;
    flex-direction: column;
    align-items: center;
    margin-top: 10px;
    margin-bottom: 10px;
    gap: 30px;
    cursor: auto;
}
</style>
