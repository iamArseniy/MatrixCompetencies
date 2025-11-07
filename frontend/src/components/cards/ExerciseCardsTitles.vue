<template>
    <div class="exercise-cards-titles">
        <h2 class="exercise-cards-titles__title text-foreground text-[22px] font-bold text-center lg:text-left">
            {{ title }}
        </h2>
        <div class="exercise-cards-titles__grid mt-4 flex flex-row flex-wrap justify-center gap-8 lg:justify-start">
            <ExerciseCard
                v-for="card in cards"
                :key="card.id"
                :name="card.name"
                :description="card.description"
                :status="card.status"
                class="exercise-cards-titles__card"
                @click="$emit('card-click', card)"
            >
            </ExerciseCard>
        </div>
    </div>
</template>

<script setup lang="ts">
import type { ExerciseStatusType } from '@common/types/exerciseStatus.ts';
import ExerciseCard from '@components/cards/ExerciseCard.vue';

defineProps<{
    title: string;
    cards: Array<{
        id: number;
        name: string;
        description: string;
        status: ExerciseStatusType;
    }>;
}>();

defineEmits(['card-click']);
</script>
