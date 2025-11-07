export const EXERCISE_TYPES = {
    TEST: 'TEST',
    TASK: 'TASK'
};

export type ExerciseType = typeof EXERCISE_TYPES[keyof typeof EXERCISE_TYPES];