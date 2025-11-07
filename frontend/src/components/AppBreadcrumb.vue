<template>
    <nav v-if="show && crumbs.length > 0" class="breadcrumb mb-6">
        <LUBreadcrumb>
            <LUBreadcrumbList class="breadcrumb__list">
                <template v-for="(crumb, index) in crumbs" :key="crumb.href">
                    <LUBreadcrumbItem class="breadcrumb__item">
                        <LUBreadcrumbLink
                            v-if="index < crumbs.length - 1"
                            :href="crumb.href"
                            class="breadcrumb__link text-foreground text-[18px]"
                        >
                            {{ crumb.text }}
                        </LUBreadcrumbLink>
                        <LUBreadcrumbPage v-else class="breadcrumb__page text-foreground text-[18px]">
                            {{ crumb.text }}
                        </LUBreadcrumbPage>
                    </LUBreadcrumbItem>
                    <LUBreadcrumbSeparator v-if="index < crumbs.length - 1" class="[&>svg]:size-6" />
                </template>
            </LUBreadcrumbList>
        </LUBreadcrumb>
    </nav>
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

interface Breadcrumb {
    text: string;
    href: string;
}
interface Props {
    crumbs: Breadcrumb[];
    show?: boolean;
}

withDefaults(defineProps<Props>(), {
    show: false,
});
</script>