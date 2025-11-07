<template>
    <div class="user-full-name-cell">
        <LUTooltip v-if="isTooltipNeeded" :delay-duration="100">
            <LUTooltipTrigger as-child>
                <span class="user-full-name-cell__name">{{ truncatedFullName }}</span>
            </LUTooltipTrigger>
            <LUTooltipContent class="max-w-xs break-words border-zinc-800 bg-zinc-900 p-2 text-zinc-50">
                <p v-if="isNameTooLong">{{ fullName }}</p>
                <div v-if="hasTags" class="user-full-name-cell__tags" :class="{ 'mt-2': isNameTooLong }">
                    <LUBadge v-for="tag in data.tags" :key="tag.id" variant="secondary">
                        {{ tag.name }}
                    </LUBadge>
                </div>
            </LUTooltipContent>
        </LUTooltip>
        <span v-else class="user-full-name-cell__name">{{ fullName }}</span>
    </div>
</template>

<script setup lang="ts">
import { LUBadge, LUTooltip, LUTooltipContent, LUTooltipTrigger } from '@lu';

import type { User } from '@/common/types/user/user';
import { truncateText } from '@/lib/utils';

const props = defineProps<{
    data: User;
    maxLength: number;
}>();

const fullName = `${props.data.lastName} ${props.data.firstName} ${props.data.patronymic ?? ''}`.trim();
const hasTags = props.data.tags && props.data.tags.length > 0;
const isNameTooLong = fullName.length > props.maxLength;
const isTooltipNeeded = isNameTooLong || hasTags;

const truncatedFullName = truncateText(fullName, props.maxLength);
</script>

<style lang="scss" scoped>
.user-full-name-cell {
    &__name {
        cursor: default;
        font-weight: 500;
    }

    &__tags {
        display: flex;
        flex-wrap: wrap;
        gap: 0.5rem;
    }
}
</style>
