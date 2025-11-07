import { questionDialogs } from '@common/dialogs/questionDialog.ts';

import type { DialogRegistration } from '@/common/types/dialog';

import { choiceTagDialogs } from './choiceTagDialogs';
import { commonDialogs } from './commonDialogs';
import { competencyDialogs } from './competencyDialogs';
import { competencyGroupDialogs } from './competencyGroupDialogs';
import { departmentDialogs } from './departmentDialogs';
import { passwordDialogs } from './passwordDialogs';
import { rateDialogs } from './rateDialogs';
import { skillDialogs } from './skillDialogs';
import { tagDialogs } from './tagDialogs';
import { userDialogs } from './userDialogs';

export const dialogRegistry: Record<string, DialogRegistration> = {
    ...commonDialogs,
    ...userDialogs,
    ...tagDialogs,
    ...competencyDialogs,
    ...competencyGroupDialogs,
    ...skillDialogs,
    ...departmentDialogs,
    ...passwordDialogs,
    ...rateDialogs,
    ...choiceTagDialogs,
    ...questionDialogs,
};
