export type LayoutConfig<T = any> = {
    title?: string;
    hideTitle?: boolean;
    createButtonText?: string;
    showFilterButton?: boolean;
    hideCreateButton?: boolean;
    hideHeader?: boolean;
    hideFooter?: boolean;
    showCrumbs?: boolean;
    breadcrumbParamKeys?: string[];
    rowActions?: {
        isEditable?: (item: T) => boolean;
        isDeletable?: (item: T) => boolean;
    };
};
