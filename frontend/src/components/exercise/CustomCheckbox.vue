<template>
    <label class="inline-flex items-center space-x-2 cursor-pointer">
        <input v-model="model" type="checkbox" class="peer hidden" :value="props.value" :disabled="disabled" />

        <div
            class="h-4 w-4 rounded border border-gray-300 flex items-center justify-center transition-colors peer-checked:bg-primary peer-checked:border-primary peer-disabled:bg-gray-200 peer-disabled:border-gray-300"
        >
            <svg
                class="h-5 w-5 text-white transition-opacity duration-150"
                :class="{ 'opacity-100': isChecked, 'opacity-0': !isChecked }"
                fill="none"
                viewBox="0 0 24 24"
                stroke="currentColor"
                stroke-width="3"
            >
                <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
            </svg>
        </div>
        <span><slot /></span>
    </label>
</template>

<script setup lang="ts">
import { computed } from 'vue';

const model = defineModel<string[] | boolean>({ required: true });

const props = defineProps<{
    value: number;
    disabled?: boolean;
}>();

const isChecked = computed(() => {
    if (Array.isArray(model.value)) {
        return model.value.includes(props.value);
    }
    return !!model.value;
});
</script>
