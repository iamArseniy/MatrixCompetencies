<template>
    <div class="tags-section">
        <LUAccordion type="single" class="" collapsible>
            <LUAccordionItem value="tags">
                <div class="tags-header-wrapper">
                    <div class="tags-header">
                        <LUAccordionTrigger class="flex items-center gap-8">
                            <span class="accordion-title">Теги</span>
                        </LUAccordionTrigger>
                        <LUButton
                            variant="outline"
                            size="lg"
                            class="add-tag-button"
                            :disabled="availableTags === 0"
                            @click="$emit('add-tag')"
                        >
                            <CirclePlus class="button-icon" />
                            Добавить тег
                        </LUButton>
                    </div>
                </div>
                <LUAccordionContent class="tags-content">
                    <div v-if="tags.length > 0" class="tags-list">
                        <LUBadge v-for="(tag, index) in tags" :key="index" variant="default">
                            <template v-if="isRemoving && removeTagId === tag.id">
                                <div class="spinner" />
                            </template>
                            <template v-else>
                                {{ tag.name }}
                                <X class="tag-remove-icon" @click.stop="$emit('remove-tag', tag.id)" />
                            </template>
                        </LUBadge>
                    </div>
                    <div v-else class="no-tags-message">Нет добавленных тегов</div>
                </LUAccordionContent>
            </LUAccordionItem>
        </LUAccordion>
    </div>
</template>

<script setup lang="ts">
import type { Tag } from '@common/types/tag/tag.ts';
import { LUAccordion, LUAccordionContent, LUAccordionItem, LUAccordionTrigger, LUBadge, LUButton } from '@lu';
import { CirclePlus, X } from 'lucide-vue-next';

defineProps<{
    tags: Tag[];
    availableTags: number;
    isRemoving: boolean;
    removeTagId: number;
}>();

defineEmits(['add-tag', 'remove-tag']);
</script>

<style scoped>
@keyframes spin {
    to {
        transform: rotate(360deg);
    }
}
.spinner {
    display: inline-block;
    width: 1rem;
    height: 1rem;
    border: 2px solid currentColor;
    border-right-color: transparent;
    border-radius: 50%;
    animation: spin 0.75s linear infinite;
}

.tags-section {
    margin-left: 48px;
}

.tags-header-wrapper {
    display: flex;
    align-items: center;
    padding: 0;
}

.tags-header {
    display: flex;
    align-items: center;
}

.add-tag-button {
    margin-left: 16px;
    height: 32px;
    display: flex;
    align-items: center;
    gap: 4px;
}

.button-icon {
    width: 16px;
    height: 16px;
}

.tags-content {
    padding-top: 8px;
    padding-bottom: 8px;
}

.tags-list {
    display: flex;
    flex-wrap: wrap;
    gap: 8px;
}

.tag-remove-icon {
    width: 12px;
    height: 12px;
    margin-left: 4px;
    cursor: pointer;
}

.no-tags-message {
    color: var(--muted-foreground);
    font-size: 14px;
}

.accordion-title {
    font-size: 18px;
    font-weight: 500;
}

@media (max-width: 480px) {
    .tags-section {
        margin-left: 16px;
    }

    .add-tag-button {
        height: 28px;
        padding: 0 8px;
        margin-left: 8px;
    }

    .button-icon {
        width: 12px;
        height: 12px;
    }

    .tags-content {
        padding: 6px 0;
    }

    .tags-list {
        gap: 6px;
    }

    .tag-remove-icon {
        width: 10px;
        height: 10px;
        margin-left: 2px;
    }
}
</style>
