import type { CompetencyGroup } from '@common/types/competencyGroup/competencyGroup.ts';
import type { Meta } from '@common/types/util/meta.ts';

export type CompetencyGroupResponse = {
    items: CompetencyGroup[];
    meta: Meta;
};
