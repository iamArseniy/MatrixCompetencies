<template>
    <MainLayout>
        <RouterView />
    </MainLayout>
    <HotkeyListener />
    <DialogContainer />
</template>
<script setup lang="ts">
import DialogContainer from '@/components/DialogContainer.vue';
import HotkeyListener from '@/components/hotkeys/HotkeyListener.vue';
import MainLayout from '@/layouts/MainLayout.vue';
</script>
