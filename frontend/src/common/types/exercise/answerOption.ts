export interface AnswerOption {
    id?: number;
    text: string;
    selected?: boolean;
    inputAnswer?: string;
    is_correct?: boolean;
    isCorrect?: boolean;
}
export interface InputAnswer {
    value: string;
}

export interface ChoiceAnswer {
    selectedOptionIds: string[];
}

export type AnswerValue = string | number | number[];

export interface TaskAnswer {
    userAnswer: string;
}
