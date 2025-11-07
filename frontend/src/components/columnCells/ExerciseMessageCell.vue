<template>
    <div class="flex gap-2">
        {{ truncateText(data.message, text_length) }}
        <LUBadge variant="outline" class="badge">
            {{ data.entityType }}
        </LUBadge>
    </div>
</template>

<script setup lang="ts">
import type { Notification } from '@common/types/notification.ts';
import { truncateText } from '@lib/utils.ts';

import LUBadge from '@/components/lu/LUBadge.vue';

const text_length = 10;

defineProps<{
    data: Notification;
}>();
</script>

<style scoped>
@media (width < 800px) {
    div {
        display: flex;
        flex-direction: column;
    }
    .badge {
        width: fit-content;
    }
}
</style>
