import type { Component, Ref } from 'vue';

export type DialogRegistration<TSubmitPayload = any, TContext = any> = {
    componentPath: string;
    description?: string;
    prefetch?: (context?: TContext) => Promise<Record<string, any>> | Record<string, any>;
    submit: (payload: TSubmitPayload, context?: TContext) => Promise<void>;
};

export type DialogState = {
    isOpen: boolean;
    component: Component | null;
    props: Record<string, any>;
    onSubmit: (payload: any) => Promise<void>;
};

export type PromiseActions = {
    resolve: (value: unknown) => void;
    reject: (reason?: any) => void;
};
export interface DialogStoreReturn {
    activeDialog: Ref<DialogState & { promiseActions?: PromiseActions }>;
    isSubmitting: Ref<boolean>;
    openDialog: (dialogKey: string, context?: any) => Promise<unknown>;
    closeDialog: (isCancel?: boolean) => void;
    handleSubmit: (payload: any) => Promise<void>;
}
