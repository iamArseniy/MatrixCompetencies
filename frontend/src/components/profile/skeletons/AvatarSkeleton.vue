<template>
    <div class="info">
        <LUSkeleton class="profile-image" />
    </div>
</template>

<script setup lang="ts">
import LUSkeleton from '@components/lu/LUSkeleton.vue';
</script>

<style scoped>
.profile-image {
    height: 120px;
    width: 120px;
    border-radius: calc(infinity * 1px);
}

@media (min-width: 481px) and (max-width: 768px) {
    .profile-image {
        height: 100px;
        width: 100px;
    }
}

@media (max-width: 481px) {
    .profile-image {
        height: 80px;
        width: 80px;
    }
}
</style>
