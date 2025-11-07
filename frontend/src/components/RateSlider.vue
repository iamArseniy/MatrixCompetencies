<template>
    <div class="rate_container w-full">
        <LULabel class="rate_container__grade">{{ value }}</LULabel>
        <LUSlider v-if="dis" v-model="sliderValues" disabled="disabled" :max="10" :step="1" />
        <LUSlider v-else v-model="sliderValues" :max="10" :step="1" />
    </div>
</template>

<script setup lang="ts">
import { LULabel, LUSlider } from '@lu';
import { computed } from 'vue';

const props = defineProps<{
    dis?: boolean;
}>();

const value = defineModel<number>({ required: true });

const sliderValues = computed({
    get: () => [value.value],
    set: (values: number[]) => {
        if (values.length > 0) {
            value.value = values[0];
        }
    },
});
</script>

<style scoped>
.rate_container {
    display: flex;
    flex-direction: column;
    align-items: center;
    gap: 30px;
}

.rate_container__grade {
    font-size: 40px;
}
</style>
