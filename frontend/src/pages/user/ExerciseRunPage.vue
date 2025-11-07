<template>
    <div v-if="exerciseStore.exercise && exerciseStore.exerciseRun" class="exercise__container">
        <div class="exercise__header">
            <LUButton variant="secondary" size="sm" class="backButton" @click="goBack"><ArrowLeft /></LUButton>
            <h1 class="exercise__title">{{ exerciseStore.exercise.name }}</h1>

            <div class="exercise__status">
                <LUBadge class="status-badge" :class="statusConfig.color">
                    {{ statusConfig.toggleText }}
                </LUBadge>
            </div>
        </div>

        <!-- TODO: использовать компоненту -->

        <div v-if="showEmployeeInfo" class="review__employee">
            <LUAvatar class="h-12 w-12 rounded-lg shadow-md">
                <LUAvatarImage
                    :src="exerciseStore.exerciseRun.employee.image"
                    :alt="exerciseStore.exerciseRun.employee.firstName"
                />
                <LUAvatarFallback class="rounded-lg">
                    {{ initials }}
                </LUAvatarFallback>
            </LUAvatar>
            <div class="review__employee-info">
                <p class="review__employee-label">Выполнил:</p>
                <p class="review__employee-name">
                    {{ exerciseStore.exerciseRun.employee.lastName }}
                    {{ exerciseStore.exerciseRun.employee.firstName }}
                </p>
            </div>
        </div>

        <ExerciseContent
            v-model="answers"
            :exercise="exerciseStore.exercise"
            :exercise-run="exerciseStore.exerciseRun"
            :questions="questions"
            :is-admin="isAdminLead"
            :is-loading="exerciseStore.isLoading"
            @save="saveAnswers"
            @submit="submitAnswers"
            @evaluate="handleEvaluate"
        />
    </div>

    <div v-else-if="exerciseStore.isLoading" class="exercise__container">
        <ExerciseSkeleton />
    </div>

    <div v-else-if="exerciseStore.error" class="exercise__error">
        <div class="error__container">
            <h2>Ошибка</h2>
            <p>{{ exerciseStore.error }}</p>
            <LUButton variant="default" @click="retryFetch">Попробовать снова</LUButton>
        </div>
    </div>

    <CompletionExerciseDialog
        :open="isDialogOpen"
        title="Поздравляем!"
        :message="getCompletionMessage()"
        @close="handleDialogClose"
    />
</template>

<script setup lang="ts">
import { EXERCISE_TYPES } from '@common/consts/exerciseTypes.ts';
import type { AnswerValue } from '@common/types/exercise/answerOption.ts';
import type { TaskQuestion, TestQuestion } from '@common/types/exercise/question.ts';
import { ExerciseStatus, type ExerciseStatusKey } from '@common/types/exerciseStatus.ts';
import CompletionExerciseDialog from '@components/dialogs/CompletionExerciseDialog.vue';
import ExerciseContent from '@components/exercise/ExerciseContent.vue';
import ExerciseSkeleton from '@components/exercise/ExerciseSkeleton.vue';
import LUBadge from '@components/lu/LUBadge.vue';
import LUAvatar from '@components/lu/avatar/LUAvatar.vue';
import LUAvatarFallback from '@components/lu/avatar/LUAvatarFallback.vue';
import LUAvatarImage from '@components/lu/avatar/LUAvatarImage.vue';
import useRole from '@composables/useRole.ts';
import { ArrowLeft } from 'lucide-vue-next';
import { computed, onMounted, reactive, ref } from 'vue';
import { onBeforeRouteUpdate } from 'vue-router';

import { LUButton } from '@/components/lu';
import router from '@/router';
import { useAuthStore } from '@/store/AuthStore.ts';
import { useExerciseRunStore } from '@/store/ExerciseRunStore.ts';

const props = defineProps<{
    runId: string;
}>();

const exerciseStore = useExerciseRunStore();
const authStore = useAuthStore();
const answers = reactive<Record<number, AnswerValue>>({});
const isDialogOpen = ref(false);
const { isAdminLead } = useRole();

const statusKey = computed<ExerciseStatusKey | null>(() => exerciseStore.exerciseRun?.status ?? null);

const statusConfig = computed(() => (statusKey.value ? ExerciseStatus[statusKey.value] : ExerciseStatus.INCOMPLETED));

const initials = computed(() => {
    const emp = exerciseStore.exerciseRun?.employee;
    return emp ? `${emp.lastName?.[0] || ''}${emp.firstName?.[0] || ''}` : '';
});

const showEmployeeInfo = computed(() => {
    const currentUserId = authStore.user?.id;
    const employeeId = exerciseStore.exerciseRun?.employee?.id;
    return !!employeeId && !!currentUserId && currentUserId !== employeeId;
});

const fetchData = async (runId: number) => {
    try {
        await exerciseStore.fetchExerciseRunById(runId);
        initializeAnswers();
    } catch (error) {
        console.error('Ошибка при загрузке данных упражнения:', error);
    }
};

const retryFetch = () => {
    fetchData(Number(props.runId));
};

const questions = computed<TestQuestion[] | TaskQuestion[]>(() => {
    if (!exerciseStore.exercise) return [];

    return exerciseStore.exercise.type !== EXERCISE_TYPES.TEST
        ? (exerciseStore.exerciseRun?.taskQuestions ?? [])
        : (exerciseStore.exerciseRun?.testQuestions ?? []);
});

const handleDialogClose = () => {
    isDialogOpen.value = false;
    goBack();
};

const handleEvaluate = async (payload: { score: number; comment: string }) => {
    if (!exerciseStore.exerciseRun) return;
    const userId = exerciseStore.exerciseRun.employee.id;
    const runId = exerciseStore.exerciseRun.id;
    await exerciseStore.evaluateTask(payload, userId, runId).catch((error: unknown) => {
        console.error('Ошибка при оценке задания:', error);
    });
};

const saveAnswers = async () => {
    try {
        await exerciseStore.saveExerciseRun(buildPayload(), Number(props.runId));
        goBack();
    } catch (error) {
        console.error('Ошибка при сохранении ответов:', error);
    }
};

const submitAnswers = async () => {
    try {
        await exerciseStore.endExerciseRun(buildPayload(), Number(props.runId));
        isDialogOpen.value = true;
    } catch (error) {
        console.error('Ошибка при отправке задания:', error);
    }
};

const goBack = () => {
    router.push(`/exercise/${exerciseStore.exercise?.id}/title`);
};

const getCompletionMessage = () => {
    if (exerciseStore.exercise?.type === EXERCISE_TYPES.TASK) {
        return 'Задание отправлено на проверку. Ожидайте результатов.';
    }
    return `Тест завершен!`;
};

const initializeAnswers = () => {
    const run = exerciseStore.exerciseRun;
    if (!run) return;

    if (exerciseStore.exercise?.type === EXERCISE_TYPES.TEST && run.responses) {
        run.responses.forEach((resp) => {
            const q = 'testQuestion' in resp ? resp.testQuestion : null;
            if (!q) return;

            if (q.type === 'INPUT') {
                answers[q.id] = q.answerOptions?.[0]?.inputAnswer ?? '';
            } else {
                const selected = q.answerOptions.filter((opt) => opt.selected).map((opt) => opt.id);
                answers[q.id] = q.type === 'RADIO' ? selected[0] : selected;
            }
        });
    } else if (exerciseStore.exercise?.type === EXERCISE_TYPES.TASK) {
        const firstQuestion = run.taskQuestions?.[0];
        const firstResponse = run.taskResponses?.[0];
        if (firstQuestion && firstResponse) answers[firstQuestion.id] = firstResponse.userAnswer;
    }
};

onMounted(() => fetchData(Number(props.runId)));

onBeforeRouteUpdate((to, from) => {
    if (to.params.id !== from.params.id) {
        fetchData(Number(to.params.id));
    }
});

const buildPayload = () => {
    if (!exerciseStore.exercise) return { answers: [] };

    const isTest = exerciseStore.exercise.type === EXERCISE_TYPES.TEST;

    return {
        answers: Object.entries(answers)
            .map(([idStr, value]) => {
                const questionId = Number(idStr);

                if (isTest) {
                    const question = exerciseStore.exerciseRun?.testQuestions?.find((q) => q.id === questionId);
                    if (!question) return null;

                    return question.type === 'INPUT'
                        ? { test_question_id: questionId, input_answer: value as string }
                        : { test_question_id: questionId, answers: Array.isArray(value) ? value : [value] };
                }

                return { task_question_id: questionId, user_answer: value as string };
            })
            .filter(Boolean),
    };
};
</script>

<style scoped lang="scss">
@use '@/assets/scss/mixins' as *;

.exercise__container {
    display: flex;
    flex-direction: column;
    justify-content: flex-start;
    padding: rem(16px) rem(20px) rem(16px) 0;
    margin: 2rem auto;
    max-width: 800px;
    width: 100%;
    text-align: left;
}

.exercise__title {
    font-size: 1.5rem;
    font-weight: 600;
    margin-bottom: 0;
}

.exercise__header {
    position: relative;
    display: flex;
    margin-bottom: 2rem;
    justify-content: center;
    align-items: center;
    gap: 1rem;
}

.exercise__status {
    position: absolute;
    right: 0;
    top: 50%;
    transform: translateY(-50%);
}

.status-badge {
    font-size: 0.875rem;
    padding: 0.5rem 1rem;
}

.backButton {
    position: absolute;
    left: 0;
    top: 50%;
    transform: translateY(-50%);
}

.exercise__error {
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: flex-start;
    margin: auto;
    text-align: center;
}

.error__container h2 {
    margin-bottom: 1rem;
}

.error__container p {
    color: var(--muted-foreground);
    margin-bottom: 1rem;
}

.review__employee {
    display: flex;
    align-items: center;
    gap: 0.75rem;
    margin-bottom: 2rem;
}

.review__employee-label {
    font-size: 1rem;
    color: var(--color-muted-foreground);
}

.review__employee-name {
    font-weight: 600;
    font-size: 1rem;
    margin-bottom: 0.25rem;
}

@media (max-width: 768px) {
    .exercise__container {
        padding: 1rem;
        margin: 0 1rem;
    }
    .exercise__header {
        flex-direction: column;
        gap: 0.5rem;
        text-align: center;
    }

    .backButton {
        position: static;
        transform: none;
        align-self: flex-start;
    }

    .exercise__status {
        position: static;
        transform: none;
        margin-top: 0.5rem;
    }

    .status-badge {
        font-size: 0.75rem;
        padding: 0.25rem 0.75rem;
    }
}
</style>
