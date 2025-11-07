<template>
    <RateForm
        :options="options"
        :form-id="formId"
        :is-admin="true"
        :hide-slider="hideSlider"
        @submit="$emit('submit', { score: $event })"
        @is-valid="$emit('is-valid', $event)"
    >
        <template #header>
            <div v-if="options.status === StatusScoreEnum.WAITING">
                <LURadioGroup v-model="selectedOption" default-value="confirm">
                    <div class="flex items-center space-x-2">
                        <LURadioGroupItem id="r1" value="confirm" />
                        <LULabel for="r1">Подтвердить</LULabel>
                    </div>
                    <div class="flex items-center space-x-2">
                        <LURadioGroupItem id="r2" value="my-rate" />
                        <LULabel for="r2">Поставить свою</LULabel>
                    </div>
                </LURadioGroup>
            </div>
            <p v-else-if="options.status === StatusScoreEnum.CONFIRM" class="text-center text-muted-foreground">
                При необходимости измените оценку
            </p>
            <p v-else class="text-center text-muted-foreground">Выставите оценку первым</p>
        </template>
    </RateForm>
</template>

<script setup lang="ts">
import { StatusScoreEnum } from '@common/consts/statusScore.enum.ts';
import RateForm from '@components/forms/RateForm.vue';
import { LULabel, LURadioGroup, LURadioGroupItem } from '@lu';
import { computed, ref } from 'vue';

import type { SkillScore } from '@/common/types/skillScore.ts';

const props = defineProps<{
    options: SkillScore;
    formId: string;
}>();

defineEmits<{
    submit: [score: SkillScore];
    'is-valid': [validity: boolean];
}>();

const selectedOption = ref<'confirm' | 'my-rate'>('confirm');

const hideSlider = computed(() => {
    return props.options.status === StatusScoreEnum.WAITING && selectedOption.value === 'confirm';
});
</script>
