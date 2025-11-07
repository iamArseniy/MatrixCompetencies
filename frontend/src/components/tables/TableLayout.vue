<template>
    <div class="flex h-full w-full flex-col p-4 sm:p-6 lg:p-8">
        <BreadcrumbSkeleton v-if="layoutConfig.showCrumbs && (isSubmitting || breadcrumbsLoading)" />
        <AppBreadcrumb v-else-if="layoutConfig.showCrumbs" :crumbs="breadcrumbs" :show="true" />

        <EntityHeader
            v-if="entityInfo"
            :title="entityInfo?.name"
            :description="entityInfo?.description"
            :is-loading="isSubmitting"
        />

        <TableHeader
            v-if="!layoutConfig.hideHeader && fetchMeta"
            v-model:search-field="fetchMeta.search"
            v-model:current-page="fetchMeta.page"
            class="mb-6"
            :layout-config="layoutConfig"
            @create="
                () =>
                    handleAction(
                        'create',
                        entityInfo && route.params[entityIdParamName]
                            ? ({ ...entityInfo, id: Number(route.params[entityIdParamName]) } as T)
                            : undefined
                    )
            "
        />

        <main class="flex-grow overflow-auto">
            <slot
                name="content"
                :data="data"
                :columns="columns"
                :is-loading="isSubmitting"
                :is-row-editable="layoutConfig.rowActions?.isEditable ?? (() => true)"
                :is-row-deletable="layoutConfig.rowActions?.isDeletable ?? (() => true)"
                @cell-click="(item: T) => handleAction('cell-click', item)"
                @row-click="(item: T) => handleAction('row-click', item)"
                @edit="(item: T) => handleAction('edit', item)"
                @delete="(item: T) => handleAction('delete', item)"
                @sort="sortColumn"
            >
                <BaseTableCard
                    v-if="isMobile && !hideMobile"
                    :data="data"
                    :columns="columns"
                    :is-loading="isSubmitting"
                    :is-row-editable="layoutConfig.rowActions?.isEditable ?? (() => true)"
                    :is-row-deletable="layoutConfig.rowActions?.isDeletable ?? (() => true)"
                    @cell-click="(item: T) => handleAction('cell-click', item)"
                    @row-click="(item: T) => handleAction('row-click', item)"
                    @edit="(item: T) => handleAction('edit', item)"
                    @delete="(item: T) => handleAction('delete', item)"
                    @sort="sortColumn"
                />
                <DataTable
                    v-else
                    :data="data"
                    :columns="columns"
                    :is-loading="isSubmitting"
                    :is-row-editable="layoutConfig.rowActions?.isEditable ?? (() => true)"
                    :is-row-deletable="layoutConfig.rowActions?.isDeletable ?? (() => true)"
                    @cell-click="(item: T) => handleAction('cell-click', item)"
                    @row-click="(item: T) => handleAction('row-click', item)"
                    @edit="(item: T) => handleAction('edit', item)"
                    @delete="(item: T) => handleAction('delete', item)"
                    @sort="sortColumn"
                />
            </slot>
        </main>

        <TableFooter
            v-if="!layoutConfig.hideFooter && !isSubmitting && totalPages && fetchMeta"
            v-model:current-page="fetchMeta.page"
            :total-pages="totalPages"
            class="mt-auto pt-4"
        />
    </div>
</template>
<script setup lang="ts" generic="T extends { id?: any; name?: string }">
import { DirectionEnum } from '@common/consts/sortDirectionEnum.ts';
import type { Entity } from '@common/types/table/EntityInfo.ts';
import type { DialogConfig } from '@common/types/table/dialogConfig.ts';
import type { LayoutConfig } from '@common/types/table/layoutConfig.ts';
import { type FetchMeta } from '@common/types/util/meta.ts';
import AppBreadcrumb from '@components/AppBreadcrumb.vue';
import BaseTableCard from '@components/tables/BaseTableCard.vue';
import DataTable from '@components/tables/DataTable.vue';
import EntityHeader from '@components/tables/EntityHeader.vue';
import TableFooter from '@components/tables/TableFooter.vue';
import TableHeader from '@components/tables/TableHeader.vue';
import BreadcrumbSkeleton from '@components/tables/skeletons/BreadcrumbSkeleton.vue';
import type { ColumnDef } from '@tanstack/vue-table';
import { useMediaQuery } from '@vueuse/core';
import { computed, useAttrs } from 'vue';
import { useRoute } from 'vue-router';

import { useBreadcrumbs } from '@/composables/useBreadcrumbs.ts';
import { useDialogStore } from '@/store/DialogStore';

type ActionType = 'create' | 'edit' | 'delete' | 'cell-click' | 'row-click';

const props = withDefaults(
    defineProps<{
        data: T[];
        columns: ColumnDef<T>[];
        layoutConfig: LayoutConfig<T>;
        isSubmitting?: boolean;
        hideMobile?: boolean;
        dialogConfig?: DialogConfig;
        totalPages?: number;
        entityInfo?: Entity;
    }>(),
    {
        isSubmitting: false,
        hideMobile: false,
        entityInfo: null,
        dialogConfig: () => ({}),
        totalPages: 1,
    }
);

const emit = defineEmits<{
    'delete-submit': [id: number];
}>();

const fetchMeta = defineModel<FetchMeta>('fetch-meta');

const attrs = useAttrs();
const route = useRoute();
const dialogStore = useDialogStore();
const { breadcrumbs, isLoading: breadcrumbsLoading } = useBreadcrumbs();
const isMobile = useMediaQuery('(max-width: 800px)');

const getCustomHandler = (action: ActionType) => {
    const handlerMap = {
        create: 'onCreateClick',
        edit: 'onEditClick',
        'cell-click': 'onCellClick',
        'row-click': 'onRowClick',
    } as const;

    const handlerName = handlerMap[action as keyof typeof handlerMap];
    return handlerName ? (attrs[handlerName] as ((item?: T) => void) | undefined) : undefined;
};

const entityIdParamName = computed(() => {
    if (route.params.competencyId) return 'competencyId';
    if (route.params.groupId) return 'groupId';
    if (route.params.departmentId) return 'departmentId';
    return 'id';
});

const sortColumn = (column: ColumnDef<T>) => {
    if (fetchMeta.value && column.id) {
        fetchMeta.value.sort = column.id;
        fetchMeta.value.direction =
            fetchMeta.value.direction === DirectionEnum.ASC ? DirectionEnum.DESC : DirectionEnum.ASC;
    }
};

const handleAction = async (action: ActionType, item?: T) => {
    const customHandler = getCustomHandler(action);
    if (customHandler) {
        customHandler(item);
        return;
    }

    if (action === 'delete') {
        if (!item || item.id === undefined) {
            return;
        }
        const message = `Вы уверены, что хотите удалить '${item.name ?? 'этот элемент'}'? Это действие необратимо.`;

        try {
            await dialogStore.openDialog('confirmDelete', { message, withInputConfirmation: true });
            emit('delete-submit', item.id);
        } catch (error) {}
        return;
    }

    const dialogKey = props.dialogConfig?.[action];
    if (dialogKey) {
        try {
            await dialogStore.openDialog(dialogKey, { item });
        } catch (error) {}
    }
};
</script>
