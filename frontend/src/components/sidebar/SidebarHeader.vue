<template>
    <SidebarHeader>
        <LUSidebarMenu>
            <LUSidebarMenuItem v-if="open">
                <LUSidebarMenuButton
                    as-child
                    class="hover:bg-sidebar hover:text-sidebar-foreground active:bg-sidebar active:text-sidebar-foreground"
                    @click.stop
                >
                    <a>
                        <AppLogo />
                        <b>Level Up</b>
                        <div class="ml-15 flex">
                            <ThemeSwitch />
                            <SidebarTrigger />
                        </div>
                    </a>
                </LUSidebarMenuButton>
            </LUSidebarMenuItem>
        </LUSidebarMenu>
        <LUSidebarMenu v-if="open">
            <div class="relative">
                <LUSidebarInput placeholder="Поиск" class="pl-10" />
                <span class="absolute start-0 inset-y-0 flex items-center justify-center px-2">
                    <Search class="size-4 text-muted-foreground" />
                </span>
            </div>
        </LUSidebarMenu>
        <LUSidebarMenu v-if="!open">
            <LUSidebarMenuButton as-child>
                <SidebarTrigger />
            </LUSidebarMenuButton>
            <LUSidebarMenuButton as-child>
                <ThemeSwitch />
            </LUSidebarMenuButton>
        </LUSidebarMenu>
    </SidebarHeader>
</template>

<script setup lang="ts">
import SidebarTrigger from '@components/sidebar/SidebarTrigger.vue';
import ThemeSwitch from '@components/sidebar/ThemeSwitch.vue';
import { LUSidebarInput, LUSidebarMenu, LUSidebarMenuButton, LUSidebarMenuItem, LUSidebarTrigger } from '@lu';
import { Search } from 'lucide-vue-next';

import AppLogo from '@/assets/icons/AppLogo.vue';
import { SidebarHeader, useSidebar } from '@/components/ui/sidebar';

const { open } = useSidebar();
</script>
