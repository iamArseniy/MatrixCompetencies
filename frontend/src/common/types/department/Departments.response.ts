import type { Department } from '@common/types/department/department.ts';
import type { Meta } from '@common/types/util/meta.ts';

export type DepartmentsResponse = {
    items: Department[];
    meta: Meta;
};
