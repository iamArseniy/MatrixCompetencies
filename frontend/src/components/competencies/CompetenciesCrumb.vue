<template>
    <div>
        <LUBreadcrumb>
            <LUBreadcrumbList>
                <template v-for="(crumb, index) in crumbs" :key="index">
                    <LUBreadcrumbItem class="text-foreground text-[18px]">
                        <LUBreadcrumbLink
                            v-if="index < crumbs.length - 1 && crumb.path"
                            :href="crumb.path"
                            class="breadcrumb__link"
                        >
                            {{ crumb.name }}
                        </LUBreadcrumbLink>
                        <LUBreadcrumbPage v-else class="breadcrumb__page">
                            {{ crumb.name }}
                        </LUBreadcrumbPage>
                    </LUBreadcrumbItem>
                    <LUBreadcrumbSeparator v-if="index < crumbs.length - 1" class="[&>svg]:size-6" />
                </template>
            </LUBreadcrumbList>
        </LUBreadcrumb>
    </div>
</template>
<script setup lang="ts">
import {
    LUBreadcrumb,
    LUBreadcrumbItem,
    LUBreadcrumbLink,
    LUBreadcrumbList,
    LUBreadcrumbPage,
    LUBreadcrumbSeparator,
} from '@lu';

import type { Breadcrumb } from '@/common/types/breadcrumb.ts';

defineProps<{
    crumbs: Breadcrumb[];
}>();
</script>
<style scoped>
.breadcrumb__link,
.breadcrumb__page {
    font-size: 18px;
    color: var(--foreground);
}
</style>
