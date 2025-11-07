<template>
    <div
        class="group flex h-40 flex-col gap-2 rounded-lg border bg-card p-6 text-card-foreground transition-all duration-200 ease-in-out hover:-translate-y-1 hover:shadow-md"
    >
        <div class="flex items-center justify-between gap-4">
            <h3 class="overflow-hidden text-ellipsis whitespace-nowrap text-lg font-semibold">
                {{ tag.name }}
            </h3>
            <div
                v-if="!isSubmitting"
                class="flex shrink-0 items-center opacity-0 transition-opacity duration-200 ease-in-out group-hover:opacity-100"
            >
                <LUButton
                    variant="ghost"
                    size="icon"
                    class="h-8 w-8 text-muted-foreground hover:bg-accent hover:text-foreground"
                    @click.stop="$emit('edit', tag)"
                >
                    <Pencil class="h-4 w-4" />
                </LUButton>
                <LUButton
                    variant="ghost"
                    size="icon"
                    class="h-8 w-8 text-muted-foreground hover:bg-accent hover:text-foreground"
                    @click.stop="$emit('delete', tag)"
                >
                    <X class="h-5 w-5" />
                </LUButton>
            </div>
            <div v-else class="flex items-center justify-center" role="status">
                <div
                    class="h-5 w-5 animate-spin rounded-full border-2 border-current border-r-transparent text-muted-foreground"
                />
            </div>
        </div>
        <p class="line-clamp-3 flex-grow overflow-hidden text-ellipsis text-sm text-muted-foreground">
            {{ tag.description || 'Нет описания' }}
        </p>
    </div>
</template>

<script setup lang="ts">
import type { Tag } from '@common/types/tag';
import { LUButton } from '@lu';
import { Pencil, X } from 'lucide-vue-next';

defineProps<{
    tag: Tag;
    isSubmitting: boolean;
}>();

defineEmits<{
    edit: [tag: Tag];
    delete: [tag: Tag];
}>();
</script>
