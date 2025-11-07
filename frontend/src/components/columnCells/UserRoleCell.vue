<template>
    <div v-if="isTooLong">
        <LUTooltip :delay-duration="100">
            <LUTooltipTrigger as-child>
                <span>{{ truncatedRole }}</span>
            </LUTooltipTrigger>
            <LUTooltipContent class="max-w-xs break-words border-zinc-800 bg-zinc-900 p-2 text-zinc-50">
                <p>{{ displayedRole }}</p>
            </LUTooltipContent>
        </LUTooltip>
    </div>
    <span v-else>{{ displayedRole }}</span>
</template>

<script setup lang="ts">
import { roleToDisplayMap } from '@common/types/roles.enum.ts';
import { LUTooltip, LUTooltipContent, LUTooltipTrigger } from '@lu';

import type { User } from '@/common/types/user/user';
import { truncateText } from '@/lib/utils';

const props = defineProps<{
    data: User;
    maxLength: number;
}>();

const mainRole = props.data?.roles?.[0] || '';
const displayedRole = roleToDisplayMap[mainRole] ?? '-';
const isTooLong = displayedRole.length > props.maxLength;
const truncatedRole = truncateText(displayedRole, props.maxLength);
</script>
