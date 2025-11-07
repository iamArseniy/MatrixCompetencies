<template>
    <div class="entity-header">
        <div v-if="!isLoading">
            <h1 v-if="title" class="entity-header__title">{{ title }}</h1>
            <p v-if="description" class="entity-header__description">{{ description }}</p>
        </div>

        <EntityHeaderSkeleton v-else/>
    </div>
</template>

<script setup lang="ts">
import EntityHeaderSkeleton from '@components/tables/skeletons/EntityHeaderSkeleton.vue';

defineProps<{
    title?: string;
    description?: string;
    isLoading?: boolean;
}>();
</script>

<style lang="scss" scoped>
.entity-header {
    text-align: start;
    margin-bottom: 2rem;
    padding-bottom: 1rem;
    padding-top: 1rem;
}
.entity-header__title {
    font-size: 1.5rem;
    font-weight: 700;
    line-height: 2rem;
    margin-bottom: 0.5rem;
    color: var(--card-foreground);
}
.entity-header__description {
    font-size: 0.875rem;
    line-height: 1.25rem;
    color: var(--muted-foreground);
}
</style>