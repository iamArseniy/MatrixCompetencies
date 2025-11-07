<template>
    <template v-for="i in rows" :key="`skeleton-card-${i}`">
        <div class="base-table-card-skeleton">
            <div class="flex flex-col gap-3">
                <LUSkeleton class="h-4 w-1/3" />
                <LUSkeleton class="h-5 w-2/3" />
            </div>
            <div class="flex flex-col gap-3">
                <LUSkeleton class="h-4 w-1/3" />
                <LUSkeleton class="h-5 w-1/2" />
            </div>
        </div>
    </template>
</template>

<script setup lang="ts">
import { LUSkeleton } from '@lu';

withDefaults(
    defineProps<{
        rows?: number;
    }>(),
    {
        rows: 2,
    }
);
</script>

<style lang="scss" scoped>
.base-table-card-skeleton {
    display: flex;
    flex-direction: column;
    gap: 1rem;
    padding: 1rem;
    border: 1px solid hsl(var(--border));
    border-radius: var(--radius);
    background-color: white;
    box-shadow: var(--shadow-sm);
}
</style>