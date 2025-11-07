<template>
    <FormItem data-slot="form-item" :class="cn('grid gap-2', props.class)">
        <slot />
    </FormItem>
</template>

<script lang="ts" setup>
import { useId } from 'reka-ui';
import { type HTMLAttributes, provide } from 'vue';

import { FormItem } from '@/components/ui/form';
import { cn } from '@/lib/utils.ts';

import { FORM_ITEM_INJECTION_KEY } from './injectionKeys';

const props = defineProps<{
    class?: HTMLAttributes['class'];
}>();

const id = useId();
provide(FORM_ITEM_INJECTION_KEY, id);
</script>
