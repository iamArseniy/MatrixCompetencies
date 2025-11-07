<template>
    <Field v-bind="$props">
        <template #default="slotProps">
            <slot v-bind="slotProps" />
        </template>
    </Field>
</template>

<script lang="ts">
import { Field } from 'vee-validate';
import { defineComponent } from 'vue';

export default defineComponent({
    name: 'LUFormField',
    components: { Field },
});
</script>
