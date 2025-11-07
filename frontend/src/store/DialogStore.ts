import { defineStore } from 'pinia';
import { type Component, defineAsyncComponent, markRaw, ref } from 'vue';

import { dialogRegistry } from '@/common/dialogs';
import type { DialogState, DialogStoreReturn, PromiseActions } from '@/common/types/dialog';

const dialogModules = import.meta.glob<Component>('/src/components/dialogs/*.vue');
export const useDialogStore = defineStore('dialog', (): DialogStoreReturn => {
    const activeDialog = ref<DialogState & { promiseActions?: PromiseActions }>({
        isOpen: false,
        component: null,
        props: {},
        onSubmit: async () => {},
    });
    const isSubmitting = ref(false);
    let isPromiseHandled = false;
    const openDialog = (dialogKey: string, context?: any): Promise<unknown> => {
        isPromiseHandled = false;
        return new Promise((resolve, reject) => {
            if (activeDialog.value.isOpen) {
                const error = new Error('Другое диалоговое окно уже открыто.');
                reject(error);
                return;
            }

            const registration = dialogRegistry[dialogKey];
            if (!registration) {
                const error = new Error(`Диалоговое окно с ключом '${dialogKey}' не зарегистрировано.`);
                reject(error);
                return;
            }

            const { componentPath, prefetch, submit } = registration;
            if (!dialogModules[componentPath]) {
                const error = new Error(`Компонент диалогового окна не найден по пути: ${componentPath}`);
                reject(error);
                return;
            }

            const handlePrefetchedProps = (prefetchedProps: Record<string, any>) => {
                activeDialog.value = {
                    isOpen: true,
                    component: markRaw(defineAsyncComponent(dialogModules[componentPath])),
                    props: {
                        ...prefetchedProps,
                    },
                    onSubmit: (payload: any) => submit(payload, context),
                    promiseActions: { resolve, reject },
                };
            };

            const prefetchResult = prefetch ? prefetch(context) : {};

            if (prefetchResult && typeof (prefetchResult as any).then === 'function') {
                (prefetchResult as Promise<Record<string, any>>).then(handlePrefetchedProps).catch((err: unknown) => {
                    reject(err);
                });
            } else {
                handlePrefetchedProps(prefetchResult as Record<string, any>);
            }
        });
    };

    const closeDialog = (isCancel = true) => {
        if (isCancel && activeDialog.value.promiseActions && !isPromiseHandled) {
            isPromiseHandled = true;
            const reason = new Error('Диалог был отменен');
            activeDialog.value.promiseActions.reject(reason);
        }

        activeDialog.value = {
            isOpen: false,
            component: null,
            props: {},
            onSubmit: async () => {},
        };
    };

    const handleSubmit = async (payload: any) => {
        isSubmitting.value = true;
        try {
            const result = await activeDialog.value.onSubmit(payload);
            if (activeDialog.value.promiseActions && !isPromiseHandled) {
                isPromiseHandled = true;
                activeDialog.value.promiseActions.resolve(result);
            }
            closeDialog(false);
        } catch (error: any) {
            if (activeDialog.value.promiseActions && !isPromiseHandled) {
                isPromiseHandled = true;
                activeDialog.value.promiseActions.reject(error);
            }
            if (error.response?.data?.message) {
                activeDialog.value.props.serverError = error.response.data.message;
            } else {
                activeDialog.value.props.serverError = 'Произошла неизвестная ошибка';
            }
        } finally {
            isSubmitting.value = false;
        }
    };

    return {
        activeDialog,
        isSubmitting,
        openDialog,
        closeDialog,
        handleSubmit,
    };
});
