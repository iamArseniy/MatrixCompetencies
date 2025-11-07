<template>
    <div
        class="relative flex h-[300px] w-[300px] cursor-pointer flex-col justify-between overflow-hidden rounded-xl border bg-card text-card-foreground shadow-sm transition-all hover:-translate-y-1 hover:shadow-md"
        @click="$emit('click')"
    >
        <slot name="badge" />
        <div class="flex flex-grow flex-col items-center justify-center p-6 text-center">
            <h3 class="text-2xl font-semibold">{{ name }}</h3>
            <p class="mt-2 line-clamp-3 text-muted-foreground">{{ description }}</p>
        </div>
        <div class="mb-6 flex justify-center px-6">
            <slot name="button" />
        </div>
    </div>
</template>

<script setup lang="ts">
defineProps<{
    name: string;
    description: string;
}>();

defineEmits(['click']);
</script>
