<template>
    <LUSidebarMenuButton
        v-if="item.dialogName"
        as-child
        :is-active="isActive"
        @click="dialogStore.openDialog(item.dialogName)"
    >
        <a>
            <component :is="item.icon" v-if="item.icon" />
            {{ item.title }}
        </a>
    </LUSidebarMenuButton>
</template>

<script setup lang="ts">
import type { SidebarMenuButton } from '@common/types/util/sidebarMenuButton.ts';
import { LUSidebarMenuButton } from '@lu';
import { computed } from 'vue';
import { useRoute } from 'vue-router';

import { useDialogStore } from '@/store/DialogStore.ts';

const props = defineProps<{
    item: SidebarMenuButton;
}>();

const route = useRoute();
const isActive = computed(() => route.path === props.item.url);
const dialogStore = useDialogStore();
</script>
