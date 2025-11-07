<template>
    <FormControl
        :id="formItemId"
        data-slot="form-control"
        :aria-describedby="!error ? `${formDescriptionId}` : `${formDescriptionId} ${formMessageId}`"
        :aria-invalid="!!error"
    >
        <slot />
    </FormControl>
</template>

<script lang="ts" setup>
import { FormControl } from '@/components/ui/form';

import { useFormField } from './useFormField';

const { error, formItemId, formDescriptionId, formMessageId } = useFormField();
</script>
