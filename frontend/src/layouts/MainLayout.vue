<template>
    <LUSidebarProvider v-model:open="store.isSidebarCollapsed">
        <AppSidebar v-if="!hideSidebar" />
        <slot v-if="!store.isMobile" />
        <div v-if="store.isMobile" class="flex flex-col justify-center w-full">
            <MobileSidebarHeader />
            <slot />
        </div>
    </LUSidebarProvider>
</template>

<script setup lang="ts">
import MobileSidebarHeader from '@components/sidebar/MobileSidebarHeader.vue';
import { LUSidebarProvider } from '@lu';
import { computed } from 'vue';
import { useRoute } from 'vue-router';

import AppSidebar from '@/components/sidebar/AppSidebar.vue';
import { useSidebarStore } from '@/store/SidebarStore.ts';

const store = useSidebarStore();

const route = useRoute();
const hideSidebar = computed(() => route.meta.hideSidebar);
</script>
