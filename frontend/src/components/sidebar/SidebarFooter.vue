<template>
    <LUSidebarFooter class="footer">
        <LUSidebarMenu>
            <LUSidebarMenuItem>
                <LUDropdownMenu>
                    <LUDropdownMenuTrigger as-child>
                        <LUSidebarMenuButton size="lg">
                            <ProfileAvatar :user="props.user" :size="32" :border="4" />
                            <div class="grid flex-1 text-left text-sm leading-tight">
                                <span class="truncate font-semibold"> {{ user.lastName }} {{ user.firstName }} </span>
                                <span class="truncate text-xs"> {{ user.email }} </span>
                            </div>
                            <ChevronsUpDown class="ml-auto size-4" />
                        </LUSidebarMenuButton>
                    </LUDropdownMenuTrigger>
                    <LUDropdownMenuContent
                        class="w-[--reka-popper-anchor-width] dropdown-content"
                        :side="isMobile ? 'bottom' : 'right'"
                        :side-offset="13"
                    >
                        <LUDropdownMenuItem @click="dialogStore.openDialog('changePassword')">
                            <span>Сменить пароль</span>
                        </LUDropdownMenuItem>
                        <LUDropdownMenuItem @click="emit('logout')">
                            <RouterLink to="/login"> Выйти </RouterLink>
                        </LUDropdownMenuItem>
                    </LUDropdownMenuContent>
                </LUDropdownMenu>
            </LUSidebarMenuItem>
        </LUSidebarMenu>
    </LUSidebarFooter>
</template>

<script setup lang="ts">
import ProfileAvatar from '@components/profile/ProfileAvatar.vue';
import {
    LUDropdownMenu,
    LUDropdownMenuContent,
    LUDropdownMenuItem,
    LUDropdownMenuTrigger,
    LUSidebarFooter,
    LUSidebarMenu,
    LUSidebarMenuButton,
    LUSidebarMenuItem,
} from '@lu';
import { ChevronsUpDown } from 'lucide-vue-next';

import type { IUser } from '@/common/types/IUser.ts';
import { useSidebar } from '@/components/ui/sidebar';
import { useDialogStore } from '@/store/DialogStore';

const props = defineProps<{
    user: IUser;
}>();

const emit = defineEmits<{
    logout: [];
}>();

const { isMobile } = useSidebar();
const dialogStore = useDialogStore();
</script>

<style lang="scss" scoped>
.dropdown-content {
    margin-bottom: 20px;
}
</style>
