<template>
    <DialogTrigger v-bind="props">
        <slot />
    </DialogTrigger>
</template>

<script setup lang="ts">
import type { DialogTriggerProps } from 'reka-ui';

import { DialogTrigger } from '@/components/ui/dialog';

const props = defineProps<DialogTriggerProps>();
</script>
