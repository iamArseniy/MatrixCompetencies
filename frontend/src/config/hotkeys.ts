export const DEFAULT_HOTKEYS: HotkeyMap = {
    createUser: 'ctrl+shift+u',
    createTag: 'ctrl+shift+t',
    createCompetency: 'ctrl+shift+c',
    createCompetencyGroup: 'ctrl+shift+g',
    createSkill: 'ctrl+shift+s',
};

export type HotkeyActionId = 'createUser' | 'createTag' | 'createCompetency' | 'createCompetencyGroup' | 'createSkill';
export type HotkeyMap = Record<HotkeyActionId, string>;
