<template>
    <div class="skeleton-header">
        <LUSkeleton class="skeleton-header__title" />
        <LUSkeleton class="skeleton-header__description" />
    </div>
</template>

<script setup lang="ts">

import LUSkeleton from "@components/lu/LUSkeleton.vue";
</script>

<style scoped>
.skeleton-header {
    display: flex;
    flex-direction: column;
    gap: 0.75rem;
}

.skeleton-header__title {
    height: 2rem;
    width: 40%;
}

.skeleton-header__description {
    height: 1.25rem;
    width: 60%;
}
</style>