<template>
    <LUSidebarGroup>
        <LUSidebarGroupLabel>Основные</LUSidebarGroupLabel>
        <LUSidebarGroupContent>
            <LUSidebarMenu>
                <LUSidebarMenuItem v-for="item in main" :key="item.title">
                    <SidebarButton :item />
                </LUSidebarMenuItem>
            </LUSidebarMenu>
        </LUSidebarGroupContent>
    </LUSidebarGroup>
</template>

<script setup lang="ts">
import type { SidebarMenuButton } from '@common/types/util/sidebarMenuButton.ts';
import SidebarButton from '@components/sidebar/SidebarButton.vue';
import { LUSidebarGroup, LUSidebarGroupContent, LUSidebarGroupLabel, LUSidebarMenu, LUSidebarMenuItem } from '@lu';

defineProps<{
    main: SidebarMenuButton[];
}>();
</script>
