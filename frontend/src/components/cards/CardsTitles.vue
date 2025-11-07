<template>
    <div>
        <h2 class="text-foreground text-[22px] font-bold text-center lg:text-left">{{ title }}</h2>
        <div class="mt-4 flex flex-row flex-wrap justify-center gap-8 lg:justify-start">
            <BaseCard
                v-for="card in cards"
                :key="card.id"
                :name="card.name"
                :description="card.description"
                @click="$emit('card-click', card)"
            >
            </BaseCard>
        </div>
    </div>
</template>
<script setup lang="ts">
import BaseCard from '@components/cards/BaseCard.vue';

defineProps<{
    title: string;
    cards: Array<{
        id: number;
        name: string;
        description: string;
    }>;
}>();

defineEmits(['card-click']);
</script>
`
