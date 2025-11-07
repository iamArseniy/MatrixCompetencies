<template>
    <div class="flex flex-col w-full gap-3 creating-task__page">
        <span v-if="props.id" class="title">Редактирование задачи</span>
        <span v-else class="title">Создание задачи</span>
        <CreateTaskForm :id="props.id" @submit="handleCreateOrEdit" />
    </div>
</template>

<script setup lang="ts">
import type { TaskPayload } from '@common/types/taskPayload.ts';
import CreateTaskForm from '@components/forms/CreateTaskForm.vue';
import { computed, onMounted } from 'vue';
import { useRouter } from 'vue-router';

import { useCompetencyStore } from '@/store/CompetencyStore.ts';
import { useTasksStore } from '@/store/TasksStore.ts';

const store = useTasksStore();
const competencyStore = useCompetencyStore();
const router = useRouter();
const props = defineProps<{ id?: number }>();

onMounted(async () => {
    await competencyStore.fetchCompetenciesWithoutPagination();
});
const handleCreateOrEdit = async (payload: TaskPayload & { createNewVersion?: boolean }) => {
    if (!props.id) {
        try {
            await store.createTask(payload);
            router.push({ path: '/exercisesPool' });
        } catch (err) {
            console.error('Не удалось создать задачу:', err);
        }
        return;
    }
    try {
        if (payload.createNewVersion) {
            await store.createNewVersionTask(payload);
            router.push({ path: '/exercisesPool' });
        } else {
            await store.updateTask(props.id, payload);
            router.push({ path: '/exercisesPool' });
        }
    } catch (err) {
        console.error('Не удалось отредактировать задачу:', err);
    }
};
</script>

<style scoped>
.creating-task__page * {
    font-size: 1.125rem;
    line-height: 1.75rem;
}

.creating-task__page {
    margin: calc(var(--spacing) * 10);
}

.title {
    font-size: 1.5rem;
    font-weight: 700;
    line-height: 2rem;
}

@media (max-width: 768px) {
    .creating-task__page * {
        font-size: 0.875rem;
        line-height: 1.25rem;
    }

    .creating-task__page {
        margin: calc(var(--spacing) * 10);
        width: 100%;
    }
}

@media (max-width: 430px) {
    .creating-task__page * {
        font-size: 0.875rem;
        line-height: 1.25rem;
    }
    .creating-task__page {
        margin: calc(var(--spacing) * 5);
        align-items: center;
        width: 100%;
    }
}
</style>
