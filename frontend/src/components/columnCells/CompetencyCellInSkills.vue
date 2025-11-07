<template>
    <div>
        {{ data.competency ? data.competency.name : '—' }}
    </div>
</template>

<script setup lang="ts">
import type { Skill } from '@common/types/skill/skills.ts';

defineProps<{
    data: Skill;
}>();
</script>
