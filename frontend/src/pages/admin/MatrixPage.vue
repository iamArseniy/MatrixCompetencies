<template>
    <div class="flex flex-col w-full gap-3 matrix__page">
        <span class="title">Матрица компетенций</span>
        <div class="matrix__multiselect-report">
            <MultiSelect
                :value="selectedDepartments"
                class="matrix__multiselect"
                :options="allDepartments"
                label="Выберите отделы"
                empty-message="Нет выбранных отделов"
                trigger-label="Отделы"
                search-placeholder="Поиск отделов..."
                empty-search-message="Отделы не найдены"
                @change="handleDepartmentChange"
            />
            <LURadioGroup v-model="selectedScoreType" class="flex justify-between" default-value="all">
                <div class="flex items-center space-x-2">
                    <LURadioGroupItem id="r1" value="all" />
                    <LULabel for="r1">Все</LULabel>
                </div>
                <div class="flex items-center space-x-2">
                    <LURadioGroupItem id="r2" value="manual" />
                    <LULabel for="r2">Ручные</LULabel>
                </div>
                <div class="flex items-center space-x-2">
                    <LURadioGroupItem id="r3" value="auto" />
                    <LULabel for="r3">Автоматические</LULabel>
                </div>
            </LURadioGroup>
            <LUButton class="matrix__make-report" @click="applyFilters">Применить фильтр</LUButton>
            <LUButton class="matrix__make-report" @click="downloadMatrix">Скачать отчёт</LUButton>
        </div>

        <div v-for="department in selectedDepartments" :key="department.value" class="department-container max-w-full">
            <div class="flex flex-col gap-5 mb-5 max-w-full">
                <div class="flex flex-col gap-5">
                    <h3>{{ department.label }}</h3>
                    <div v-if="matrixData[department?.value]" class="flex flex-col justify-between">
                        <LULabel>Лид: {{ matrixData[department?.value].users[0]?.name ?? '-' }}</LULabel>
                        <LULabel>
                            Пользователей в отделе: {{ matrixData[department?.value].header.totalUsersInDepartment }}
                        </LULabel>
                        <LULabel
                            >Пользователей в таблице:
                            {{ matrixData[department?.value].header.totalUsersInTable }}</LULabel
                        >
                        <LULabel>
                            Компетенций в отделе:
                            {{ matrixData[department?.value].header.totalCompetenciesInDepartment }}
                        </LULabel>
                        <LULabel>
                            Компетенций в таблице: {{ matrixData[department?.value].header.totalCompetenciesInTable }}
                        </LULabel>
                    </div>
                </div>
            </div>

            <!-- Таблица -->
            <div v-if="matrixData[department?.value]" class="matrix-table-container flex-1">
                <table class="matrix-table">
                    <thead>
                        <tr>
                            <th rowspan="2"></th>
                            <th rowspan="2">Пользователь</th>
                            <th rowspan="2">Тип оценки</th>
                            <template
                                v-for="competency in matrixData[department?.value].competencies"
                                :key="competency.id"
                            >
                                <th :colspan="competency?.skills.length + 1">{{ competency.name }}</th>
                            </template>
                        </tr>
                        <tr>
                            <template
                                v-for="competency in matrixData[department?.value].competencies"
                                :key="competency.id"
                            >
                                <th v-for="skill in competency.skills" :key="skill.id">{{ skill.name }}</th>
                                <th class="total-col">Итого</th>
                            </template>
                        </tr>
                    </thead>

                    <tbody>
                        <template v-for="user in matrixData[department?.value].users" :key="user.id">
                            <tr>
                                <td :rowspan="2">
                                    <CustomCheckbox v-model="makePersonalMatrix" :value="String(user.id)" />
                                </td>
                                <td :rowspan="2">{{ user.name }}</td>
                                <td>Авт</td>
                                <template
                                    v-for="competency in matrixData[department?.value].competencies"
                                    :key="competency.id"
                                >
                                    <td v-for="skill in competency.skills" :key="skill.id">
                                        {{ getScore(user, competency.id, skill.id, 'auto') }}
                                    </td>
                                    <td class="total-col">{{ getTotal(user, competency.id, 'auto') }}</td>
                                </template>
                            </tr>
                            <tr>
                                <td>Руч</td>
                                <template
                                    v-for="competency in matrixData[department?.value].competencies"
                                    :key="competency.id"
                                >
                                    <td v-for="skill in competency.skills" :key="skill.id">
                                        {{ getScore(user, competency.id, skill.id, 'manual') }}
                                    </td>
                                    <td class="total-col">{{ getTotal(user, competency.id, 'manual') }}</td>
                                </template>
                            </tr>
                        </template>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</template>

<script setup lang="ts">
import type { Competency } from '@common/types/competency/competency.ts';
import type { User } from '@common/types/user/user.ts';
import type { SelectOption } from '@common/types/util/selectOptions.ts';
import MultiSelect from '@components/MultiSelect.vue';
import CustomCheckbox from '@components/exercise/CustomCheckbox.vue';
import LUButton from '@components/lu/LUButton.vue';
import LULabel from '@components/lu/LULabel.vue';
import LURadioGroup from '@components/lu/radio/LURadioGroup.vue';
import LURadioGroupItem from '@components/lu/radio/LURadioGroupItem.vue';
import { download } from '@ionic/cli/lib/utils/http';
import { computed, onMounted, ref } from 'vue';

import { useDepartmentStore } from '@/store/DepartmentStore.ts';
import { useMatrixStore } from '@/store/MatrixStore.ts';

type MatrixResponse = Record<
    string,
    {
        header: {
            departmentName: string;
            leadName: string;
            totalUsersInDepartment: number;
            totalUsersInTable: number;
            totalCompetenciesInDepartment: number;
            totalCompetenciesInTable: number;
        };
        competencies: Competency[];
        users: User[];
    }
>;
interface SelectOptionDepartments {
    value: number;
    name: string;
}

// const selectedDepartments = ref<SelectOptionDepartments[]>([]);
const selectedDepartments = ref<SelectOption[]>([]);
const makePersonalMatrix = ref<[]>([]);
const selectedScoreType = ref<string>('all');
const departmentStore = useDepartmentStore();
const matrixStore = useMatrixStore();

onMounted(async () => {
    await departmentStore.fetchAllDepartments();
    allDepartments.value = departmentStore.departments.map((d) => ({
        value: d.id,
        label: d.name,
    }));
});

const allDepartments = ref<SelectOption[]>([]);
const result = computed(() => {
    return selectedDepartments.value.reduce<
        Record<string, { competencies?: number[]; scoreType?: string; users?: number[] }>
    >((acc, dept) => {
        const item: { competencies: number[]; scoreType?: string; users: number[] } = {
            competencies: [],
            users: [],
        };
        if (selectedScoreType.value !== 'all') {
            item.scoreType = selectedScoreType.value;
        }
        acc[String(dept.value)] = item;
        return acc;
    }, {});
});

const matrixData = ref<MatrixResponse>({});
const applyFilters = async () => {
    const response = await matrixStore.fetchMatrixForDepartment(result.value);
    matrixData.value = response;
};

const downloadMatrix = async () => {
    const response = await matrixStore.exportMatrix(result.value);
};

const getScore = (user: any, competencyId: any, skillId: any, type: any) => {
    const scores = user.scores[String(competencyId)] ?? [];
    const skillScore = scores.find((s: any) => s.skillId === skillId);
    return skillScore ? skillScore[type] : '-';
};

const getTotal = (user: any, competencyId: any, type: any) => {
    const scores = user.scores[String(competencyId)] ?? [];
    const totalScore = scores.find((s: any) => s.total);
    return totalScore ? totalScore[type] : '-';
};

const handleDepartmentChange = (newSelection: any) => {
    selectedDepartments.value = newSelection;
};
</script>

<style scoped>
.matrix__page * {
    font-size: 1.125rem;
    line-height: 1.75rem;
}

.matrix__page {
    margin: calc(var(--spacing) * 10);
}

.title {
    font-size: 1.5rem;
    font-weight: 700;
    line-height: 2rem;
}

.matrix__multiselect-report {
    width: 100%;
    display: flex;
    flex-direction: column;
    gap: 1rem;
}

.matrix__make-report {
    max-width: 20rem;
}

.matrix-table-container {
    width: fit-content;
    max-width: 1500px;
    overflow-x: auto;
    border: 1px solid #ccc;
}

.matrix-table {
    text-align: center;
    overflow-x: auto;
    white-space: nowrap;
}
.matrix-table th,
.matrix-table td {
    border: 1px solid #ccc;
    padding: 4px 8px;
}
.matrix-table th {
    background: #f6f6f6;
}

.total-col {
    background-color: #00cb2e;
    font-weight: bold;
}

@media (max-width: 768px) {
    .matrix__page * {
        font-size: 0.875rem;
        line-height: 1.25rem;
    }

    .matrix__page {
        margin: calc(var(--spacing) * 10);
        width: 100%;
    }
    .matrix__make-report {
        width: 10rem;
    }
}

@media (max-width: 430px) {
    .matrix__page * {
        font-size: 0.875rem;
        line-height: 1.25rem;
    }
    .matrix__page {
        margin: calc(var(--spacing) * 5);

        width: 100%;
    }
    .matrix__multiselect {
        width: 100%;
    }
    .matrix__multiselect-report {
        width: 100%;
        display: flex;
        flex-direction: column;
        gap: 1rem;
    }
    .matrix__make-report {
        width: 100%;
    }
}
</style>
