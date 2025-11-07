import type { _direction } from './_direction.ts';

export interface Task {
    id: number;
    direction: _direction;
    competency: string;
}
