<template>
    <div
        class="flex justify-center items-center hover:bg-sidebar-accent hover:text-sidebar-accent-foreground h-7 w-7 rounded-md"
        @click.stop="toggleSidebar"
    >
        <PanelLeft class="size-4" />
        <span class="sr-only">Toggle Sidebar</span>
    </div>
</template>

<script setup lang="ts">
import { useSidebar } from '@components/ui/sidebar';
import { PanelLeft } from 'lucide-vue-next';

const { toggleSidebar } = useSidebar();
</script>
