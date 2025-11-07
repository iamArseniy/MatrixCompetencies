<template>
    <Command
        :class="
            cn('bg-popover text-popover-foreground flex h-full w-full flex-col overflow-hidden rounded-md', props.class)
        "
    >
        <slot />
    </Command>
</template>

<script setup lang="ts">
import type { ListboxRootEmits, ListboxRootProps } from 'reka-ui';
import type { HTMLAttributes } from 'vue';

import { Command } from '@/components/ui/command';
import { cn } from '@/lib/utils.ts';

const props = withDefaults(defineProps<ListboxRootProps & { class?: HTMLAttributes['class'] }>(), {
    modelValue: '',
});

defineEmits<ListboxRootEmits>();
</script>
