export type ExerciseStatusType = keyof typeof ExerciseStatus;
export const ExerciseStatus = {
    NOT_BEGUN: {
        color: 'bg-ring',
        buttonText: 'Начать',
        toggleText: 'Не начат',
    },
    INCOMPLETED: {
        color: 'bg-b2',
        buttonText: 'Продолжить',
        toggleText: 'В процессе',
    },
    COMPLETED: {
        color: 'bg-b3',
        buttonText: 'Пройти заново',
        toggleText: 'Завершен',
    },
    INREVIEW: {
        color: 'bg-chart-4',
        buttonText: 'Открыть',
        toggleText: 'Проверяется',
    },
} as const;

export interface ExcersiceItem {
    id: number;
    status: ExerciseStatusType;
    name: string;
    description: string;
}
