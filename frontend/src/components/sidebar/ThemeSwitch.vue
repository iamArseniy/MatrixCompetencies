<template>
    <div
        class="flex justify-center items-center hover:bg-sidebar-accent hover:text-sidebar-accent-foreground h-7 w-7 rounded-md"
        @click="mode = mode === 'dark' ? 'light' : 'dark'"
    >
        <Moon v-if="mode === 'dark'" class="size-4" />
        <Sun v-else class="size-4" />
    </div>
</template>
<script setup lang="ts">
import { useColorMode } from '@vueuse/core';
import { Moon, Sun } from 'lucide-vue-next';

const mode = useColorMode();
</script>
