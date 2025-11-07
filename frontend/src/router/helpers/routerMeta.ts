import 'vue-router';

export {};

declare module 'vue-router' {
    interface RouteMeta {
        adminLeadRequired?: boolean;
        userRequired?: boolean;
        hideSidebar?: boolean;
    }
}
