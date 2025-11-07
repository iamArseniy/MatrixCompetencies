<template>
    <div class="flex justify-left items-center">
        {{ data.score }}
    </div>
</template>

<script setup lang="ts">
import type { Test } from '@/common/types/test.ts';

// TODO delete, dont use withCell
const props = defineProps<{
    data: Test;
}>();
</script>
