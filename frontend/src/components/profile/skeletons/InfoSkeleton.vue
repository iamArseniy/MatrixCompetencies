<template>
    <div class="info">
        <LUSkeleton class="profile-image" />
        <div class="profile-info">
            <LUSkeleton class="profile-info__item1" />
            <LUSkeleton class="profile-info__item" />
            <LUSkeleton class="profile-info__item" />
        </div>
    </div>
</template>

<script setup lang="ts">
import LUSkeleton from '@components/lu/LUSkeleton.vue';
</script>

<style scoped>
.info {
    display: flex;
    flex-direction: row;
    align-items: center;
    gap: 15px;
    margin: 40px 0 8px 40px;
}
.profile-image {
    height: 120px;
    width: 120px;
    border-radius: calc(infinity * 1px);
}

.profile-info {
    display: flex;
    flex-direction: column;
    gap: 15px;
}

.profile-info__item {
    height: 20px;
    width: 200px;
    border-radius: calc(infinity * 1px);
}

.profile-info__item1 {
    height: 25px;
    width: 300px;
    border-radius: calc(infinity * 1px);
}

@media (min-width: 481px) and (max-width: 768px) {
    .info {
        margin: 15px 0 0 10px;
    }
    .profile-image {
        height: 100px;
        width: 100px;
    }
    .profile-info__item1 {
        width: 200px;
    }
    .profile-info__item {
        width: 150px;
    }
}

@media (max-width: 481px) {
    .info {
        margin: 10px 0 0 5px;
    }
    .profile-image {
        height: 80px;
        width: 80px;
    }
    .profile-info__item1 {
        height: 15px;
        width: 100px;
    }
    .profile-info__item {
        height: 10px;
        width: 80px;
    }
}
</style>
