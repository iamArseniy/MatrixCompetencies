<template>
    <div v-if="isTooLong">
        <LUTooltip :delay-duration="100">
            <LUTooltipTrigger as-child>
                <span>{{ truncatedDepartmentName }}</span>
            </LUTooltipTrigger>
            <LUTooltipContent class="max-w-xs break-words border-zinc-800 bg-zinc-900 p-2 text-zinc-50">
                <p>{{ departmentName }}</p>
            </LUTooltipContent>
        </LUTooltip>
    </div>
    <span v-else>{{ departmentName }}</span>
</template>

<script setup lang="ts">
import { LUTooltip, LUTooltipContent, LUTooltipTrigger } from '@lu';

import type { User } from '@/common/types/user/user';
import { truncateText } from '@/lib/utils';

const props = defineProps<{
    data: User;
    maxLength: number;
}>();

const departmentName = props.data.department?.name ?? '-';
const isTooLong = departmentName.length > props.maxLength;
const truncatedDepartmentName = truncateText(departmentName, props.maxLength);
</script>
