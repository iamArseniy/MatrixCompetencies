import { ref, watch } from 'vue';
import { useRoute, useRouter } from 'vue-router';

import type { Breadcrumb } from '@/common/types/breadcrumb';
import { breadcrumbsDynamicNamesMap } from '@/router/helpers/BreadcrumbsDynamicNamesMap.ts';

export function useBreadcrumbs() {
    const router = useRouter();
    const route = useRoute();
    const breadcrumbs = ref<Breadcrumb[]>([]);
    const isLoading = ref(false);

    const generateCrumbs = async (currentPath: string) => {
        if (route.path !== currentPath) {
            return;
        }

        isLoading.value = true;
        const matchedRoutes = route.matched.filter((record) => record.meta?.breadcrumb);

        const crumbPromises = matchedRoutes.map(async (record) => {
            const { breadcrumb, storeKey, paramName } = record.meta as {
                breadcrumb: string | ((name: string) => string);
                storeKey?: string;
                paramName?: string;
            };
            let text = '';

            if (typeof breadcrumb === 'function') {
                if (!storeKey || !paramName) {
                    text = 'Ошибка конфигурации роута';
                } else {
                    const entityId = route.params[paramName] as string;
                    const getName = breadcrumbsDynamicNamesMap.get(storeKey);

                    if (entityId && getName) {
                        try {
                            const name = await getName(entityId);
                            if (!name) return null;
                            text = breadcrumb(name);
                        } catch (error) {
                            console.warn('Ошибка при получении имени для хлебной крошки:', error);
                            return null;
                        }
                    } else {
                        text = 'Загрузка...';
                    }
                }
            } else {
                text = breadcrumb;
            }

            const path = Object.entries(route.params).reduce(
                (accPath, [key, value]) => accPath.replace(`:${key}`, String(value)),
                record.path
            );

            return {
                text,
                href: router.resolve(path).href,
                isCurrent: router.resolve(path).path === route.path,
            };
        });

        const resolvedCrumbs = await Promise.all(crumbPromises);

        if (route.path === currentPath) {
            breadcrumbs.value = resolvedCrumbs.filter((crumb): crumb is Breadcrumb => crumb !== null);
        }
        isLoading.value = false; // <-- Выключаем загрузку
    };

    watch(
        () => route.path,
        (newPath) => {
            breadcrumbs.value = [];
            generateCrumbs(newPath);
        },
        { immediate: true }
    );

    return {
        breadcrumbs,
        isLoading,
    };
}
