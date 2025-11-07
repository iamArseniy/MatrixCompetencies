<template>
    <div v-if="warningMessage" class="warning-message">
        <AlertTriangle class="warning-message__icon" />
        <p class="warning-message__text">{{ warningMessage }}</p>
    </div>
</template>

<script setup lang="ts">
import type { SelectOption } from '@common/types/util/selectOptions.ts';
import { AlertTriangle } from 'lucide-vue-next';
import { computed } from 'vue';

const props = withDefaults(
    defineProps<{
        initialItems: SelectOption[];
        currentItems: number[];
        itemName?: string;
    }>(),
    {
        itemName: 'элемент',
    }
);

const removedItems = computed(() => {
    const currentIds = new Set(props.currentItems ?? []);
    return props.initialItems.filter((option) => !currentIds.has(option.value));
});

const warningMessage = computed(() => {
    const count = removedItems.value.length;
    if (count === 0) return '';

    const names = removedItems.value.map((opt) => opt.label);
    const itemNameInCorrectForm = count === 1 ? props.itemName : `${props.itemName}ы`;

    if (count === 1) {
        return `Внимание! ${itemNameInCorrectForm} "${names[0]}" будет удален.`;
    }
    return `Внимание! ${itemNameInCorrectForm} (${count}): "${names.join('", "')}" будут удалены.`;
});
</script>

<style lang="scss" scoped>
.warning-message {
    display: flex;
    align-items: flex-start;
    gap: 0.5rem;
    border-radius: var(--radius);
    background-color: oklch(from var(--destructive) l c h / 0.1);
    color: var(--destructive);
    font-size: 0.875rem;
    margin-bottom: 1rem;

    &__icon {
        flex-shrink: 0;
        width: 1.25rem;
        height: 1.25rem;
        margin-top: 2px;
    }

    &__text {
        word-break: break-word;
    }
}
</style>
