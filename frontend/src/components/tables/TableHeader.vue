<template>
    <div class="table-header">
        <h1 v-if="!layoutConfig?.hideTitle" class="table-header__title">
            {{ layoutConfig.title }}
        </h1>
        <div class="table-header__controls">
            <div class="table-header__search-group">
                <LUInput placeholder="Поиск..." class="w-full" @input="handleInput" />
                <LUButton v-if="layoutConfig?.showFilterButton" variant="outline" class="flex-shrink-0">
                    <Settings2 class="mr-2 h-4 w-4" />
                    <LUButton>Фильтр</LUButton>
                </LUButton>
            </div>
            <LUButton
                v-if="!layoutConfig.hideCreateButton"
                size="lg"
                class="w-full shrink-0 sm:w-auto"
                variant="outline"
                @click="$emit('create')"
            >
                <CirclePlus class="mr-2 h-5 w-5" />
                {{ layoutConfig.createButtonText }}
            </LUButton>
        </div>
    </div>
</template>

<script setup lang="ts">
import type { LayoutConfig } from '@common/types/table/layoutConfig.ts';
import { LUButton, LUInput } from '@lu';
import { useDebounceFn } from '@vueuse/core';
import { CirclePlus, Settings2 } from 'lucide-vue-next';

defineProps<{
    layoutConfig: LayoutConfig;
}>();

defineEmits<{
    create: [];
}>();

const searchField = defineModel<string>('search-field', { required: true });
const currentPage = defineModel<number>('current-page', { required: true });

const debouncedSearch = useDebounceFn((query: string) => {
    searchField.value = query;
    currentPage.value = 1;
}, 300);

const handleInput = (event: Event) => {
    debouncedSearch((event.target as HTMLInputElement).value);
};
</script>

<style lang="scss" scoped>
.table-header {
    display: flex;
    flex-direction: column;
    gap: 1.5rem;

    @media (min-width: 768px) {
        flex-direction: row;
        justify-content: space-between;
        align-items: center;
    }
}
.table-header__title {
    font-size: 1.5rem;
    font-weight: 700;
    line-height: 2rem;
}

.table-header__controls {
    display: flex;
    flex-direction: column;
    gap: 1rem;
    width: 100%;

    @media (min-width: 768px) {
        flex-direction: row;
        justify-content: flex-end;
        align-items: center;
        width: auto;
        flex: 1;
    }
}
.table-header__search-group {
    display: flex;
    gap: 1rem;
    width: 100%;

    @media (min-width: 768px) {
        width: auto;
        flex: 1;
        min-width: 300px;
    }
}
</style>
