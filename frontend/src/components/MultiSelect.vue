<template>
    <div ref="rootElementRef" class="multi-select space-y-2">
        <LULabel>{{ label }}</LULabel>

        <div v-if="isLoading" class="space-y-2">
            <LUSkeleton class="h-12 w-full rounded-md" />
            <LUSkeleton class="h-9 w-full rounded-md" />
        </div>

        <template v-else>
            <div
                v-if="value.length > 0"
                class="multi-select__selected-items flex min-h-12 max-h-32 flex-wrap gap-2 overflow-y-auto rounded-md border bg-accent/10 p-2"
            >
                <LUBadge
                    v-for="item in value"
                    :key="item.value"
                    variant="secondary"
                    class="multi-select__badge flex h-auto max-w-full items-center gap-1 rounded-md py-1 pl-2 pr-1 transition-colors hover:bg-secondary/80"
                    @click="toggleItem(item)"
                >
                    <span class="whitespace-normal break-all text-left">{{ item.label }}</span>
                    <button
                        class="ml-1 self-start rounded-full p-0.5 hover:bg-accent/50"
                        @click.stop="toggleItem(item)"
                    >
                        <X class="h-3 w-3" />
                    </button>
                </LUBadge>
            </div>
            <div
                v-show="value.length === 0"
                class="text-muted-foreground rounded-md border bg-accent/5 p-3 text-center text-sm"
            >
                {{ emptyMessage }}
            </div>

            <LUPopover v-model:open="isPopoverOpen">
                <LUPopoverTrigger as-child>
                    <div class="trigger-wrapper" :class="{ disabled: isDisabled }" @click.stop="handleTriggerClick">
                        <Search class="h-4 w-4 opacity-50" />
                        <span class="text-sm">
                            {{ value.length > 0 ? `Выбрано: ${value.length}` : triggerLabel }}
                        </span>
                    </div>
                </LUPopoverTrigger>
                <LUPopoverContent
                    :style="{ width: `${popoverWidth}px` }"
                    class="multi-select__popover-content p-0"
                    align="start"
                >
                    <LUCommand>
                        <LUCommandInput v-model="search" :placeholder="searchPlaceholder" class="h-9" />
                        <LUCommandEmpty>{{ emptySearchMessage }}</LUCommandEmpty>
                        <LUCommandList class="max-h-[200px] overflow-y-auto">
                            <LUCommandGroup>
                                <LUCommandItem
                                    v-for="item in filteredOptions"
                                    :key="item.value"
                                    :value="String(item.value)"
                                    @select="() => toggleItem(item)"
                                >
                                    <span class="truncate">{{ item.label }}</span>
                                </LUCommandItem>
                            </LUCommandGroup>
                        </LUCommandList>
                    </LUCommand>
                </LUPopoverContent>
            </LUPopover>
        </template>
    </div>
</template>

<script setup lang="ts">
import type { SelectOption } from '@common/types/util/selectOptions';
import LUSkeleton from '@components/lu/LUSkeleton.vue';
import {
    LUBadge,
    LUCommand,
    LUCommandEmpty,
    LUCommandGroup,
    LUCommandInput,
    LUCommandItem,
    LUCommandList,
    LULabel,
    LUPopover,
    LUPopoverContent,
    LUPopoverTrigger,
} from '@lu';
import { useEventListener } from '@vueuse/core';
import { Search, X } from 'lucide-vue-next';
import { computed, onMounted, ref } from 'vue';

const props = withDefaults(
    defineProps<{
        value?: SelectOption[];
        options: SelectOption[];
        label?: string;
        emptyMessage?: string;
        triggerLabel?: string;
        searchPlaceholder?: string;
        emptySearchMessage?: string;
        isLoading?: boolean;
    }>(),
    {
        value: () => [],
        isLoading: false,
    }
);

const emit = defineEmits(['change']);

const search = ref('');
const rootElementRef = ref<HTMLDivElement | null>(null);
const popoverWidth = ref(0);

const isPopoverOpen = ref(false);

const isDisabled = computed(() => {
    return props.isLoading || props.options.length === props.value.length;
});

const handleTriggerClick = () => {
    if (!isDisabled.value) {
        return;
    }
    isPopoverOpen.value = !isPopoverOpen.value;
};

const updatePopoverWidth = (): void => {
    if (rootElementRef.value) {
        popoverWidth.value = rootElementRef.value.offsetWidth;
    }
};

onMounted(() => {
    updatePopoverWidth();
});

useEventListener(window, 'resize', updatePopoverWidth);

const filteredOptions = computed(() =>
    props.options.filter(
        (option) =>
            option.label.toLowerCase().includes(search.value.toLowerCase()) &&
            !props.value.some((selected) => selected.value === option.value)
    )
);

const toggleItem = (item: SelectOption): void => {
    const isSelected = props.value.some((selected) => selected.value === item.value);

    let newValue: SelectOption[];

    if (isSelected) {
        newValue = props.value.filter((selected) => selected.value !== item.value);
    } else {
        newValue = [...props.value, item];
        if (newValue.length === props.options.length) {
            isPopoverOpen.value = false;
        }
    }
    emit('change', newValue);

    search.value = '';
};
</script>

<style lang="scss" scoped>
.multi-select {
    &__selected-items {
        scrollbar-width: thin;
        scrollbar-color: hsl(var(--border)) hsl(var(--background));

        &::-webkit-scrollbar {
            width: 6px;
        }

        &::-webkit-scrollbar-track {
            background: hsl(var(--background));
            border-radius: 10px;
        }

        &::-webkit-scrollbar-thumb {
            background-color: hsl(var(--border));
            border-radius: 10px;
            border: 3px solid hsl(var(--background));
        }
    }
}
.trigger-wrapper {
    display: flex;
    width: 100%;
    align-items: center;
    gap: 0.5rem;
    border-radius: 0.375rem;
    border: 1px solid var(--color-border);
    padding: 0.5rem 0.75rem;
    transition-property: color, background-color, border-color, text-decoration-color, fill, stroke;
    transition-timing-function: cubic-bezier(0.4, 0, 0.2, 1);
    transition-duration: 150ms;
}

.trigger-wrapper:not(.disabled) {
    cursor: pointer;
}

.trigger-wrapper:not(.disabled):hover {
    background-color: oklch(from var(--color-accent) l c h / 0.5);
}

.trigger-wrapper.disabled {
    cursor: not-allowed;
    opacity: 0.5;
}
</style>
