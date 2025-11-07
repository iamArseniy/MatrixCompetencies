<script setup lang="ts">
import { useEventListener } from '@vueuse/core';
import { onMounted } from 'vue';

import { getCombinationFromEvent } from '@/common/hotkeys/utils';
import { useDialogStore } from '@/store/DialogStore';
import { useHotkeySettingsStore } from '@/store/useHotkeySettingsStore';

const dialogStore = useDialogStore();
const settingsStore = useHotkeySettingsStore();

onMounted(() => {
    settingsStore.initializeSettings();
});

useEventListener(document, 'keydown', (event: KeyboardEvent) => {
    const target = event.target as HTMLElement;
    if (['INPUT', 'TEXTAREA', 'SELECT'].includes(target.tagName) || target.isContentEditable) {
        return;
    }

    const combination = getCombinationFromEvent(event);

    if (combination) {
        const actionId = settingsStore.invertedHotkeys[combination];

        if (actionId) {
            event.preventDefault();
            event.stopPropagation();
            dialogStore.openDialog(actionId);
        }
    }
});
</script>
