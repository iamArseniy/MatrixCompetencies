<template>
    <LUCard class="exercise-card">
        <LUTooltip>
            <LUTooltipTrigger as-child>
                <LUBadge
                    variant="default"
                    :class="`${viewConfig.color} hover:${viewConfig.color}`"
                    class="badge absolute h-6 w-6 rounded-full"
                ></LUBadge>
            </LUTooltipTrigger>
            <LUTooltipContent>
                <p>{{ viewConfig.toggleText }}</p>
            </LUTooltipContent>
        </LUTooltip>
        <h1 class="exercise-card__title">{{ exercise.name }}</h1>

        <div class="exercise-card__description">
            <p>{{ exercise.description }}</p>
            <p class="exercise-card__author">Автор теста: {{ exercise.creator_name }} {{ exercise.creator_surname }}</p>
        </div>

        <div class="exercise-card__score">
            <p>{{ viewConfig.scoreText }}</p>
            <template v-if="viewConfig.showScore">
                <span class="score-value">{{ exerciseRun?.resultScore ?? '—' }}</span>
                <span class="score-max"> / {{ 10 }}</span>
            </template>
        </div>

        <div class="exercise-card__actions">
            <LUButton
                v-if="viewConfig.isCompleted"
                variant="outline"
                class="exercise-button"
                size="lg"
                :disabled="!!error"
                @click="emit('start')"
            >
                Пройти заново
            </LUButton>

            <LUButton
                v-if="viewConfig.isCompleted"
                variant="default"
                class="exercise-button"
                size="lg"
                @click="emit('view')"
            >
                Посмотреть результат
            </LUButton>

            <LUButton v-else variant="default" class="exercise-button" size="lg" @click="emit(viewConfig.action)">
                {{ viewConfig.actionText }}
            </LUButton>
        </div>

        <p v-if="error" class="error-message">{{ error }}</p>
    </LUCard>
</template>

<script setup lang="ts">
import type { Exercise } from '@common/types/exercise/exercise.ts';
import type { ExerciseRun } from '@common/types/exercise/exerciseRun.ts';
import { ExerciseStatus, type ExerciseStatusKey } from '@common/types/exerciseStatus.ts';
import LUBadge from '@components/lu/LUBadge.vue';
import LUButton from '@components/lu/LUButton.vue';
import LUCard from '@components/lu/card/LUCard.vue';
import { LUTooltip, LUTooltipContent, LUTooltipTrigger } from '@lu';
import { computed } from 'vue';

const props = defineProps<{
    exercise: Exercise;
    exerciseRun?: ExerciseRun | null;
    error: string | null;
}>();

const emit = defineEmits<(e: 'start' | 'continue' | 'view') => void>();

const viewConfig = computed(() => {
    const statusKey = props.exercise.status as ExerciseStatusKey;
    const statusDetails = ExerciseStatus[statusKey] ?? ExerciseStatus.NOT_BEGUN;

    let scoreText = 'Вы еще не проходили это задание';
    let showScore = false;

    switch (statusKey) {
        case 'COMPLETED':
        case 'INREVIEW':
            scoreText = 'Ваш результат:';
            showScore = true;
            break;
        case 'INCOMPLETED':
            scoreText = 'Задание не завершено';
            break;
    }

    return {
        ...statusDetails,
        scoreText,
        showScore,
        isCompleted: statusKey === 'COMPLETED',
    };
});
</script>

<style lang="scss" scoped>
.exercise-card {
    display: flex;
    text-align: center;
    padding: 2rem;
    width: 600px;
    max-width: 100%;
    min-height: 400px;
}

.exercise-card__title {
    font-size: 1.5rem;
    font-weight: 600;
    margin-bottom: 1rem;
    word-break: break-word;
}

h1 {
    font-weight: bold;
    margin-bottom: 2rem;
}

.exercise-card__description {
    text-align: left;
    color: var(--muted-foreground);
    line-height: 1.5;
    margin: 0 auto 1.5rem auto;
}

.exercise-card__author {
    margin-top: 1rem;
    font-weight: 600;
}

.exercise-card__status {
    font-weight: 600;
    margin-bottom: 1rem;
}

.exercise-card__score {
    margin-bottom: 2rem;
    font-size: 1.25rem;
    font-weight: 500;
}

.exercise-card__actions {
    display: flex;
    gap: 1rem;
    justify-content: center;
}

.exercise-button {
    flex: 1;
}
</style>
