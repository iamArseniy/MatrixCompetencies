import type { User } from '@common/types/user/user.ts';
import { type ClassValue, clsx } from 'clsx';
import { twMerge } from 'tailwind-merge';

export function cn(...inputs: ClassValue[]) {
    return twMerge(clsx(inputs));
}

export function getMaxTextLength(columnCount: number): number {
    switch (true) {
        case columnCount <= 2:
            return 40;
        case columnCount === 3:
            return 30;
        case columnCount === 4:
            return 20;
        default:
            return 15;
    }
}

export function getFullName(user: User): string {
    return [user.lastName, user.firstName, user.patronymic].filter(Boolean).join(' ');
}

export function truncateText(text: unknown, maxLength: number): string {
    if (text === null || text === undefined || typeof text === 'object') {
        return '';
    }

    const str = String(text);
    if (str.length <= maxLength) {
        return str;
    }
    return `${str.slice(0, maxLength).trimEnd()}...`;
}
