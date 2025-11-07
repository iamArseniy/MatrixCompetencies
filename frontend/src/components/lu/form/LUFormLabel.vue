<template>
    <FormLabel
        data-slot="form-label"
        :data-error="!!error"
        :class="cn('data-[error=true]:text-destructive-foreground', props.class)"
        :for="formItemId"
    >
        <slot />
    </FormLabel>
</template>

<script lang="ts" setup>
import type { LabelProps } from 'reka-ui';
import type { HTMLAttributes } from 'vue';

import { FormLabel } from '@/components/ui/form';
import { Label } from '@/components/ui/label';
import { cn } from '@/lib/utils';

import { useFormField } from './useFormField';

const props = defineProps<LabelProps & { class?: HTMLAttributes['class'] }>();

const { error, formItemId } = useFormField();
</script>
