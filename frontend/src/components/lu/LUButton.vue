<template>
    <Button :class="cn(buttonVariants({ variant, size }), props.class)" :size="size" :variant="variant">
        <slot />
    </Button>
</template>

<script setup lang="ts">
import { type PrimitiveProps } from 'reka-ui';
import type { HTMLAttributes } from 'vue';

import { Button, buttonVariants } from '@/components/ui/button';
import { type ButtonVariants } from '@/components/ui/button';
import { cn } from '@/lib/utils.ts';

const props = withDefaults(
    defineProps<
        PrimitiveProps & {
            variant?: ButtonVariants['variant'];
            size?: ButtonVariants['size'];
            class?: HTMLAttributes['class'];
        }
    >(),
    {
        as: 'button',
    }
);
</script>

<style scoped></style>
