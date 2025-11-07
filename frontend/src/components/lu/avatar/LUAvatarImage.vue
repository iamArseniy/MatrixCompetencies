<template>
    <AvatarImage data-slot="avatar-image" v-bind="props" class="aspect-square size-full">
        <slot />
    </AvatarImage>
</template>

<script setup lang="ts">
import type { AvatarImageProps } from 'reka-ui';

import { AvatarImage } from '@/components/ui/avatar';

const props = defineProps<AvatarImageProps>();
</script>
