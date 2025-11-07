<template>
    <LUCollapsible class="group/collapsible">
        <LUSidebarGroup>
            <LUSidebarGroupLabel as-child>
                <LUCollapsibleTrigger>
                    Таблицы
                    <ChevronDown class="ml-auto transition-transform group-data-[state=open]/collapsible:rotate-180" />
                </LUCollapsibleTrigger>
            </LUSidebarGroupLabel>
            <LUCollapsibleContent>
                <LUSidebarGroupContent>
                    <LUSidebarMenu>
                        <LUSidebarMenuItem v-for="item in tables" :key="item.title">
                            <SidebarButton :item />
                        </LUSidebarMenuItem>
                    </LUSidebarMenu>
                </LUSidebarGroupContent>
            </LUCollapsibleContent>
        </LUSidebarGroup>
    </LUCollapsible>
</template>

<script setup lang="ts">
import type { SidebarMenuButton } from '@common/types/util/sidebarMenuButton.ts';
import SidebarButton from '@components/sidebar/SidebarButton.vue';
import {
    LUCollapsible,
    LUCollapsibleContent,
    LUCollapsibleTrigger,
    LUSidebarGroup,
    LUSidebarGroupContent,
    LUSidebarGroupLabel,
    LUSidebarMenu,
    LUSidebarMenuItem,
} from '@lu';
import { ChevronDown } from 'lucide-vue-next';

defineProps<{
    tables: SidebarMenuButton[];
}>();
</script>
