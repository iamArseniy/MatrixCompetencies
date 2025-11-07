<template>
    <form :id="formId" @submit.prevent="emit('submit', selectedTag)">
        <LUFormField v-slot="{ componentField }" name="tag">
            <div class="tags-container">
                <div>
                    <LULabel>Выберите тег, он отобразится в профиле пользователя</LULabel>
                </div>
                <div>
                    <LUSelect v-bind="componentField" v-model="selectedTag" required>
                        <LUSelectTrigger>
                            <LUSelectValue placeholder="Выберите тег" />
                        </LUSelectTrigger>
                        <LUSelectContent class="max-h-50 overflow-y-auto">
                            <LUSelectGroup>
                                <LUSelectItem
                                    v-for="tag in props.options.availableTags"
                                    :key="tag.value"
                                    :value="tag.value"
                                >
                                    {{ tag.label }}
                                </LUSelectItem>
                            </LUSelectGroup>
                        </LUSelectContent>
                    </LUSelect>
                </div>
            </div>
        </LUFormField>
    </form>
</template>

<script setup lang="ts">
import type { SelectOption } from '@common/types/util/selectOptions';
import {
    LUFormField,
    LULabel,
    LUSelect,
    LUSelectContent,
    LUSelectGroup,
    LUSelectItem,
    LUSelectTrigger,
    LUSelectValue,
} from '@lu';
import { useForm } from 'vee-validate';
import { ref, watch } from 'vue';

import { choiceTagSchema } from '@/common/schemas/ChoiceTagSchema.ts';

const props = defineProps<{
    options: {
        availableTags: SelectOption[];
    };
    formId: string;
}>();

const emit = defineEmits<{
    submit: [tagId: number];
    'is-valid': [validity: boolean];
}>();
const selectedTag = ref<number>(0);

const form = useForm({
    validationSchema: choiceTagSchema,
});

watch(
    () => form.meta.value.valid,
    (newState) => {
        emit('is-valid', newState);
    },
    {
        immediate: true,
    }
);
</script>
