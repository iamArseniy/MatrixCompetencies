<template>
    <div v-if="totalPages > 1 || isLoading" class="table-footer-container">
        <p class="pagination-text">
            <template v-if="!isLoading">
                Страница {{ currentPage }} из {{ totalPages }}
            </template>
            <template v-else>
                Страница <LUSkeleton class="skeleton-placeholder" /> из <LUSkeleton class="skeleton-placeholder" />
            </template>
        </p>
        <div class="pagination-controls">
                <LUButton size="lg" variant="outline" :disabled="isLoading || currentPage === 1" @click="goToFirstPage">
                    <ChevronsLeft />
                </LUButton>
                <LUButton size="lg" variant="outline" :disabled="isLoading || currentPage === 1" @click="goToPreviousPage">
                    <ChevronLeft />
                </LUButton>
                <LUButton size="lg" variant="outline" :disabled="isLoading || currentPage === totalPages" @click="goToNextPage">
                    <ChevronRight />
                </LUButton>
                <LUButton size="lg" variant="outline" :disabled="isLoading || currentPage === totalPages" @click="goToLastPage">
                    <ChevronsRight />
                </LUButton>
            </div>
        </div>
</template>

<script setup lang="ts">
import { LUButton } from '@lu';
import { ChevronLeft, ChevronRight, ChevronsLeft, ChevronsRight } from 'lucide-vue-next';
import LUSkeleton from '@components/lu/LUSkeleton.vue';

const props = withDefaults(
    defineProps<{
        totalPages: number;
        isLoading?: boolean;
    }>(),
    {
        isLoading: false,
    }
);

const currentPage = defineModel<number>('current-page', { required: true });

const goToFirstPage = (): void => {
    if (currentPage.value !== 1) {
        currentPage.value = 1;
    }
};

const goToPreviousPage = (): void => {
    if (currentPage.value > 1) {
        currentPage.value--;
    }
};

const goToNextPage = (): void => {
    if (currentPage.value < props.totalPages) {
        currentPage.value++;
    }
};

const goToLastPage = (): void => {
    if (currentPage.value !== props.totalPages) {
        currentPage.value = props.totalPages;
    }
};
</script>

<style scoped>
.table-footer-container {
    display: flex;
    justify-content: space-between;
    align-items: center;
}

.pagination-text {
    font-size: 0.875rem;
    color: hsl(var(--muted-foreground));
    white-space: nowrap;

    display: flex;
    align-items: center;
    gap: 0.4rem;
}

.skeleton-placeholder {
    display: inline-block;
    height: 1.25rem;
    width: 2rem;
    vertical-align: middle;
}

.pagination-controls {
    display: flex;
    gap: 0.5rem;
}

@media (min-width: 640px) {
    .table-footer-container {
        /* Возвращаем ваше оригинальное поведение для десктопа */
        justify-content: flex-end;
        gap: 1.5rem;
    }
}
</style>
