<template>
    <div class="flex justify-around items-center bg-sidebar pt-2 pb-2 m-2 rounded-lg shadow-sm">
        <SidebarTrigger />
        <div class="flex gap-2">
            <AppLogo class="w-5 h-5" />
            <b>Level Up</b>
        </div>
        <ThemeSwitch />
    </div>
</template>

<script setup lang="ts">
import SidebarTrigger from '@components/sidebar/SidebarTrigger.vue';
import ThemeSwitch from '@components/sidebar/ThemeSwitch.vue';

import AppLogo from '@/assets/icons/AppLogo.vue';
</script>
