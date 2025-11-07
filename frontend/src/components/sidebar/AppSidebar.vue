<template>
    <LUSidebar collapsible="icon" variant="floating">
        <SidebarHeader v-if="!isMobile" />
        <LUSidebarContent>
            <SidebarMainGroup :main="store.sidebarItems.main" />
            <SidebarTablesGroup
                v-if="isAdminLead"
                v-model:open="store.isTablesCollapsed"
                :tables="store.sidebarItems.tables"
            />

            <SidebarConstructorGroup
                v-if="open && isAdminLead && !isMobile"
                v-model:open="store.isExtraCollapsed"
                :subs="store.sidebarItems.constructor.dialogs.subs"
                :menu="store.sidebarItems.constructor.dialogs.menu"
                :settings="store.sidebarItems.constructor.settings"
            />
        </LUSidebarContent>
        <SidebarFooter :user="authStore.user" @logout="() => authStore.logout()" />
    </LUSidebar>
</template>

<script setup lang="ts">
import SidebarConstructorGroup from '@components/sidebar/SidebarConstructorGroup.vue';
import SidebarMainGroup from '@components/sidebar/SidebarMainGroup.vue';
import SidebarTablesGroup from '@components/sidebar/SidebarTablesGroup.vue';
import useRole from '@composables/useRole.ts';
import { LUSidebar, LUSidebarContent } from '@lu';
import { onMounted, watch } from 'vue';

import SidebarFooter from '@/components/sidebar/SidebarFooter.vue';
import SidebarHeader from '@/components/sidebar/SidebarHeader.vue';
import { useSidebar } from '@/components/ui/sidebar';
import { useAuthStore } from '@/store/AuthStore.ts';
import { useSidebarStore } from '@/store/SidebarStore.ts';

const store = useSidebarStore();
const authStore = useAuthStore();
const { open, isMobile, setOpenMobile } = useSidebar();

const { isAdminLead } = useRole();

watch(
    () => store.isSidebarCollapsed,
    (isOpen) => {
        if (!isOpen) {
            store.isTablesCollapsed = true;
        }
    }
);

watch(
    () => isMobile.value,
    (newVal) => {
        store.isMobile = newVal;
    }
);

onMounted(() => {
    setOpenMobile(false);
    if (!isMobile.value) store.isMobile = false;
});
</script>
