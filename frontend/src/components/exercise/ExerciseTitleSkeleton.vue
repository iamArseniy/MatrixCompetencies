<template>
    <LUCard class="exercise-card">
        <LUSkeleton class="h-8 w-2/3 mb-6 mx-auto" />

        <div class="exercise-card__description">
            <div class="space-y-3 mb-4">
                <LUSkeleton class="h-5 w-full" />
                <LUSkeleton class="h-5 w-5/6" />
            </div>
            <LUSkeleton class="h-4 w-1/3 mt-2" />
        </div>

        <div class="exercise-card__score">
            <LUSkeleton class="h-5 w-1/2 mx-auto mb-3" />
            <div class="flex justify-center gap-2">
                <LUSkeleton class="h-6 w-10" />
                <LUSkeleton class="h-6 w-12" />
            </div>
        </div>

        <div class="exercise-card__actions">
            <LUSkeleton class="h-10 w-28" />
            <LUSkeleton class="h-10 w-32" />
        </div>
    </LUCard>
</template>

<script setup lang="ts">
import LUSkeleton from '@components/lu/LUSkeleton.vue';
import LUCard from '@components/lu/card/LUCard.vue';
</script>

<style scoped>
.exercise-card {
    display: flex;
    flex-direction: column;
    text-align: center;
    padding: 2rem;
    width: 600px;
    max-width: 100%;
    min-height: 400px;
}

.exercise-card__description {
    text-align: left;
    margin: 0 auto 1.5rem auto;
    width: 100%;
}

.exercise-card__score {
    margin-bottom: 2rem;
}

.exercise-card__actions {
    display: flex;
    gap: 1rem;
    justify-content: center;
}
</style>
