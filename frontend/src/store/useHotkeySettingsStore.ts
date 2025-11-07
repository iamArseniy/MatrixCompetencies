import { defineStore } from 'pinia';
import { computed, ref } from 'vue';

import { DEFAULT_HOTKEYS } from '@/config/hotkeys';
import type { HotkeyActionId, HotkeyMap } from '@/config/hotkeys';

export const useHotkeySettingsStore = defineStore('hotkeySettings', () => {
    const hotkeys = ref<HotkeyMap>({ ...DEFAULT_HOTKEYS });
    const invertedHotkeys = computed(() => {
        return Object.fromEntries(
            Object.entries(hotkeys.value).map(([action, combination]) => [combination, action])
        ) as Record<string, HotkeyActionId>;
    });

    const initializeSettings = () => {
        const storedSettings = localStorage.getItem('hotkey-settings');
        if (storedSettings) {
            try {
                hotkeys.value = { ...DEFAULT_HOTKEYS, ...JSON.parse(storedSettings) };
            } catch (e) {
                console.error('Ошибка при чтении настроек горячих клавиш:', e);
                hotkeys.value = { ...DEFAULT_HOTKEYS };
            }
        }
        localStorage.setItem('hotkey-settings', JSON.stringify(hotkeys.value));
    };

    const updateHotkey = (actionId: HotkeyActionId, newCombination: string) => {
        const existingAction = invertedHotkeys.value[newCombination];
        if (existingAction && existingAction !== actionId) {
            throw new Error(`Комбинация "${newCombination}" уже используется для другого действия.`);
        }
        hotkeys.value[actionId] = newCombination;
        localStorage.setItem('hotkey-settings', JSON.stringify(hotkeys.value));
    };

    return {
        hotkeys,
        invertedHotkeys,
        initializeSettings,
        updateHotkey,
    };
});
