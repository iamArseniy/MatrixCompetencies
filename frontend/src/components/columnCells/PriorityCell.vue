<template>
    <div class="flex">
        <BicepsIcon
            v-for="i in MAX_PRIORITY"
            :key="i"
            :class="['h-5 w-5', i <= data.priority ? 'text-blue-600' : 'text-gray-300']"
        />
    </div>
</template>

<script setup lang="ts">
import type { Skill } from '@common/types/skill/skills.ts';

import BicepsIcon from '@/assets/icons/BicepsIcon.vue';

defineProps<{
    data: Skill;
}>();

const MAX_PRIORITY = 3;
</script>
