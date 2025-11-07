<template>
    <LUCollapsible class="group/collapsible">
        <LUSidebarGroup>
            <LUSidebarGroupLabel as-child>
                <LUCollapsibleTrigger>
                    Дополнительно
                    <ChevronDown class="ml-auto transition-transform group-data-[state=open]/collapsible:rotate-180" />
                </LUCollapsibleTrigger>
            </LUSidebarGroupLabel>
            <LUCollapsibleContent>
                <LUSidebarGroupContent>
                    <LUSidebarMenu>
                        <LUSidebarMenuItem>
                            <SidebarButton :item="settings" />
                        </LUSidebarMenuItem>
                        <LUSidebarMenuItem>
                            <SidebarButton :item="menu" />
                            <LUSidebarMenuSub>
                                <LUSidebarMenuSubItem v-for="(item, idx) in subs" :key="idx">
                                    <SidebarConstructorButton :item />
                                </LUSidebarMenuSubItem>
                            </LUSidebarMenuSub>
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
import SidebarConstructorButton from '@components/sidebar/SidebarConstructorButton.vue';
import {
    LUCollapsible,
    LUCollapsibleContent,
    LUCollapsibleTrigger,
    LUSidebarGroup,
    LUSidebarGroupContent,
    LUSidebarGroupLabel,
    LUSidebarMenu,
    LUSidebarMenuItem,
    LUSidebarMenuSub,
    LUSidebarMenuSubItem,
} from '@lu';
import { ChevronDown } from 'lucide-vue-next';

defineProps<{
    subs: SidebarMenuButton[];
    menu: SidebarMenuButton;
    settings: SidebarMenuButton;
}>();
</script>
