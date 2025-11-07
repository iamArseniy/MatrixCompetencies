<template>
    <LUCombobox v-model="valueCombobox" by="label">
        <LUComboboxAnchor as-child>
            <LUComboboxTrigger as-child class="w-full">
                <LUButton variant="outline" class="justify-between">
                    <div class="flex gap-2">
                        <div class="max-w-[200px] overflow-hidden truncate">
                            <span>{{ valueCombobox?.label ?? props.listName }}</span>
                        </div>
                        <RequiredIndicator/>
                    </div>
                    <ChevronsUpDown class="ml-2 h-4 w-4 shrink-0 opacity-50" />
                </LUButton>
            </LUComboboxTrigger>
        </LUComboboxAnchor>

        <LUComboboxList
            disable-outside-pointer-events
            class="w-full max-w-[250px]"
            align="center"
        >
            <div class="relative items-center w-full">
                <LUComboboxInput class="focus-visible:ring-0 border-0 rounded-none h-10 w-full" :placeholder="props.listName"/>
            </div>
            <LUScrollArea class="max-h-60 rounded-md overflow-auto w-full">
                <LUComboboxEmpty class="w-full">
                    Ничего не найдено.
                </LUComboboxEmpty>

                <LUComboboxGroup class="w-full">
                    <LUComboboxItem
                        v-for="item in props.list"
                        :key="item.value"
                        :value="item"
                        class="w-full break-all"
                    >
                        {{ item.label }}

                        <LUComboboxItemIndicator>
                            <Check class="ml-auto h-4 w-4" />
                        </LUComboboxItemIndicator>
                    </LUComboboxItem>
                </LUComboboxGroup>
            </LUScrollArea>
        </LUComboboxList>
    </LUCombobox>
</template>

<script setup lang="ts">

import { Check, ChevronsUpDown } from 'lucide-vue-next';
import RequiredIndicator from '@/components/RequiredIndicator.vue';
import LUComboboxTrigger from '@components/lu/combobox/LUComboboxTrigger.vue';
import LUScrollArea from '@components/lu/scroll-area/LUScrollArea.vue';
import LUCombobox from '@components/lu/combobox/LUCombobox.vue';
import LUComboboxEmpty from '@components/lu/combobox/LUComboboxEmpty.vue';
import LUComboboxInput from '@components/lu/combobox/LUComboboxInput.vue';
import LUComboboxItem from '@components/lu/combobox/LUComboboxItem.vue';
import LUComboboxItemIndicator from '@components/lu/combobox/LUComboboxItemIndicator.vue';
import LUComboboxAnchor from '@components/lu/combobox/LUComboboxAnchor.vue';
import LUComboboxList from '@components/lu/combobox/LUComboboxList.vue';
import LUComboboxGroup from '@components/lu/combobox/LUComboboxGroup.vue';
import LUButton from '@components/lu/LUButton.vue';
import { computed, ref } from 'vue';
import type { SelectOption } from '@common/types/util/selectOptions.ts';

const props = defineProps<{
    modelValue: SelectOption | null;
    list: Array<SelectOption>,
    listName: string,
    isRequired: boolean
}>();

const emit = defineEmits<{
    (e: 'update:modelValue', value: SelectOption | null): void
}>();

const valueCombobox = computed({
    get: () => props.modelValue,
    set: (val) => emit('update:modelValue', val)
});

</script>

<style scoped>
*{
    font-size: 1.125rem;
    line-height: 1.75rem;
}
@media (max-width: 768px) {
    * {
        font-size: 0.875rem;
        line-height: 1.25rem;
    }
}
</style>