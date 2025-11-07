<template>
    <div class="p-4 sm:p-6 lg:p-8">
        <h1 class="text-2xl font-bold mb-6">Настройки горячих клавиш</h1>
        <div class="max-w-2xl mx-auto">
            <p class="text-muted-foreground mb-6">
                Используйте эти комбинации клавиш для быстрого создания новых сущностей в системе. Горячие клавиши не
                работают, когда вы находитесь в полях ввода текста.
            </p>
            <LUCard>
                <LUTable>
                    <LUTableHeader>
                        <LUTableRow>
                            <LUTableHead class="w-[200px]">Комбинация</LUTableHead>
                            <LUTableHead>Действие</LUTableHead>
                            <LUTableHead class="w-[100px] text-right">Управление</LUTableHead>
                        </LUTableRow>
                    </LUTableHeader>
                    <LUTableBody>
                        <LUTableRow v-for="(combination, actionId) in settingsStore.hotkeys" :key="actionId">
                            <LUTableCell class="font-medium">
                                <div v-if="editingActionId === actionId" class="text-blue-600 animate-pulse">
                                    {{
                                        pressedModifiers.length > 0
                                            ? formatCombination(pressedModifiers.join('+')) + ' + ...'
                                            : 'Нажмите новую комбинацию...'
                                    }}
                                </div>
                                <code v-else class="hotkey-code">
                                    {{ formatCombination(combination) }}
                                </code>
                            </LUTableCell>
                            <LUTableCell>{{
                                dialogRegistry[actionId]?.description || 'Действие не найдено'
                            }}</LUTableCell>
                            <LUTableCell class="text-right">
                                <LUButton
                                    v-if="editingActionId === actionId"
                                    variant="ghost"
                                    size="sm"
                                    @click="cancelEdit"
                                >
                                    Отмена
                                </LUButton>
                                <LUButton
                                    v-else
                                    variant="ghost"
                                    size="sm"
                                    @click="startEdit(actionId as HotkeyActionId)"
                                >
                                    Изменить
                                </LUButton>
                            </LUTableCell>
                        </LUTableRow>
                    </LUTableBody>
                </LUTable>
            </LUCard>
            <div v-if="errorMessage" class="mt-4 text-sm text-red-600 bg-red-100 p-3 rounded-md">
                {{ errorMessage }}
            </div>
        </div>
    </div>
</template>
<script setup lang="ts">
import { LUButton, LUCard, LUTable, LUTableBody, LUTableCell, LUTableHead, LUTableHeader, LUTableRow } from '@lu';
import { useEventListener } from '@vueuse/core';
import { onMounted, ref } from 'vue';

import { dialogRegistry } from '@/common/dialogs';
import { formatCombination } from '@/common/hotkeys/utils';
import { type HotkeyActionId, useHotkeySettingsStore } from '@/store/useHotkeySettingsStore';

const settingsStore = useHotkeySettingsStore();
const editingActionId = ref<HotkeyActionId | null>(null);
const errorMessage = ref('');
const pressedModifiers = ref<string[]>([]);

onMounted(() => {
    settingsStore.initializeSettings();
});

const startEdit = (actionId: HotkeyActionId) => {
    editingActionId.value = actionId;
    errorMessage.value = '';
    pressedModifiers.value = [];
};

const cancelEdit = () => {
    editingActionId.value = null;
    pressedModifiers.value = [];
};

const modifierKeyMap: Record<string, string> = {
    Control: 'ctrl',
    Shift: 'shift',
    Alt: 'alt',
    Meta: 'meta',
};

useEventListener(document, 'keydown', (event: KeyboardEvent) => {
    if (!editingActionId.value) return;

    event.preventDefault();
    event.stopPropagation();

    const modifier = modifierKeyMap[event.key];

    if (modifier) {
        if (!pressedModifiers.value.includes(modifier)) {
            pressedModifiers.value.push(modifier);
        }
        return;
    }

    if (pressedModifiers.value.length === 0) {
        errorMessage.value =
            'Горячая клавиша должна содержать как минимум одну клавишу-модификатор (Ctrl, Shift, Alt, Meta).';
        return;
    }

    const mainKey = event.key.toLowerCase();
    const newCombination = [...pressedModifiers.value, mainKey].join('+');

    try {
        settingsStore.updateHotkey(editingActionId.value, newCombination);
        cancelEdit();
    } catch (error: any) {
        errorMessage.value = error.message;
    }
});

useEventListener(document, 'keyup', (event: KeyboardEvent) => {
    if (!editingActionId.value) return;

    const modifier = modifierKeyMap[event.key];
    if (modifier) {
        pressedModifiers.value = pressedModifiers.value.filter((m) => m !== modifier);
    }
});
</script>
<style scoped>
.hotkey-code {
    background-color: hsl(var(--muted));
    padding: 0.2em 0.4em;
    margin: 0;
    font-size: 85%;
    border-radius: 6px;
}
</style>
