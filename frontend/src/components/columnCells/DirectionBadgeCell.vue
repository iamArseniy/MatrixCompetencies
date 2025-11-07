<template>
    <div class="flex items-center">
        <LUBadge variant="outline" class="font-normal">
            {{ data.direction }}
        </LUBadge>
    </div>
</template>

<script setup lang="ts" generic="TData extends { direction: string }">
import { LUBadge } from '@lu';

defineProps<{
    data: TData;
}>();
</script>
