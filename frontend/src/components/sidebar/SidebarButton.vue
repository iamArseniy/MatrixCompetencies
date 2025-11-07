<template>
    <RouterLink :to="item.url">
        <LUSidebarMenuButton as-child :is-active="isActive">
            <a>
                <component :is="item.icon" v-if="item.icon" />
                {{ item.title }}
            </a>
        </LUSidebarMenuButton>
    </RouterLink>
</template>

<script setup lang="ts">
import type { SidebarMenuButton } from '@common/types/util/sidebarMenuButton.ts';
import { LUSidebarMenuButton } from '@lu';
import { computed } from 'vue';
import { useRoute } from 'vue-router';

const props = defineProps<{
    item: SidebarMenuButton;
}>();

const route = useRoute();
const isActive = computed(() => route.path === props.item.url);
</script>
