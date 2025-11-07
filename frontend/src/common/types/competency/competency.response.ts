import type { Competency } from '@common/types/competency/competency.ts';
import type { Meta } from '@common/types/util/meta.ts';

export type CompetencyResponse = {
    items: Competency[];
    meta: Meta;
};
