<template>
    <div>{{ data.lead?.lastName }} {{ data.lead?.firstName }} {{ data.lead?.patronymic }}</div>
</template>

<script setup lang="ts">
import type { Department } from '@common/types/department/department.ts';

defineProps<{
    data: Department;
}>();
</script>
