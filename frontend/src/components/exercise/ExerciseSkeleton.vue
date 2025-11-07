<template>
    <LUSkeleton class="h-8 w-2/3 mb-6" />

    <div class="space-y-4 mb-8">
        <LUSkeleton class="h-6 w-full" />
        <LUSkeleton class="h-6 w-5/6" />
        <LUSkeleton class="h-6 w-4/6" />
    </div>

    <div class="exercise__button-row">
        <LUSkeleton class="h-10 w-24" />
        <LUSkeleton class="h-10 w-28" />
    </div>
</template>

<script setup lang="ts">
import LUSkeleton from "@components/lu/LUSkeleton.vue";
</script>

<style scoped>
.exercise__button-row {
    display: flex;
    flex-direction: row;
    justify-content: space-between;
    align-items: center;
    gap: 1rem;
}
</style>