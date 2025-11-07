<template>
    <div class="results">
        <div class="group-info">
            <LUSkeleton class="group-info__item" />
            <div class="competencies-info">
                <LUSkeleton v-for="i in itemsCount" :key="i" class="competencies-info__item" />
            </div>
            <div class="tables">
                <LUSkeleton class="tables__item" />
                <LUSkeleton class="tables__item" />
            </div>
        </div>
    </div>
</template>

<script setup lang="ts">
import LUSkeleton from '@components/lu/LUSkeleton.vue';
import { useMediaQuery } from '@vueuse/core';
import { computed } from 'vue';

const isDesktop = useMediaQuery('(min-width: 769px) && (max-width: 1200px)');
const isTablet = useMediaQuery('(min-width: 481px) && (max-width: 768px)');
const isMobile = useMediaQuery('(max-width: 480px)');

const itemsCount = computed(() => {
    if (isDesktop) return 4;
    if (isTablet) return 3;
    if (isMobile.value) return 2;
    return 5;
});
</script>

<style scoped>
.results {
    display: flex;
    flex-direction: column;
    margin: 20px 0 10px 40px;
}

.competencies-info {
    display: flex;
    flex-direction: row;
    gap: 15px;
}

.group-info {
    display: flex;
    flex-direction: column;
    gap: 15px;
}
.competencies-info__item {
    height: 150px;
    width: 150px;
    border-radius: 10px;
}
.group-info__item {
    height: 30px;
    width: 200px;
    border-radius: 10px;
}

.tables {
    display: flex;
    flex-direction: row;
    gap: 50px;
    margin: 20px 10px 0 10px;
}

.tables__item {
    height: 350px;
    width: 350px;
}

@media (max-width: 1100px) {
    .tables {
        flex-direction: column;
        gap: 10px;
        align-items: center;
    }

    .competencies-info {
        display: flex;
        flex-direction: row;
        gap: 15px;
    }

    .competencies-info__item {
        height: 120px;
        width: 120px;
    }
}
@media (min-width: 481px) and (max-width: 768px) {
    .results {
        margin: 20px;
    }
    .tables__item {
        height: 200px;
        width: 200px;
    }
}

@media (max-width: 481px) {
    .results {
        margin: 10px;
    }
    .tables__item {
        width: 180px;
        height: 180px;
    }
    .tables {
        margin: 0;
    }
}
</style>
