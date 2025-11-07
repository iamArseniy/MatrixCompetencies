export type TestStatus = 'Ожидает проверки' | 'Пройден' | 'В процессе';
export type TestType = 'Задача' | 'Тестирование';

export interface Test {
    id: number;
    name: string;
    type?: TestType;
    user_score: string;
    isCommented?: boolean;
    status?: TestStatus;
    date?: string;
}
