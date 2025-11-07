<template>
    {{ truncatedDepartmentName }}
</template>

<script setup lang="ts">
import type { GradingNotification } from '@common/types/gradingNotification.ts';
import { truncateText } from '@lib/utils.ts';

const props = defineProps<{
    data: GradingNotification;
    maxLength: number;
}>();

const MessageName = props.data.message ?? '-';
const isTooLong = MessageName.length > props.maxLength;
const truncatedDepartmentName = truncateText(MessageName, props.maxLength);
</script>

<style scoped></style>
