export const formatCombination = (combo: string): string => {
    if (!combo) return 'Не назначено';
    return combo
        .split('+')
        .map((key) => key.charAt(0).toUpperCase() + key.slice(1))
        .join(' + ');
};

export const getCombinationFromEvent = (event: KeyboardEvent): string | null => {
    const modifiers: string[] = [];

    if (event.ctrlKey) modifiers.push('ctrl');
    if (event.shiftKey) modifiers.push('shift');
    if (event.altKey) modifiers.push('alt');
    if (event.metaKey) modifiers.push('meta');

    const mainKey = event.key.toLowerCase();

    if (['control', 'shift', 'alt', 'meta'].includes(mainKey)) {
        return null;
    }

    if (modifiers.length === 0) {
        return null;
    }

    modifiers.push(mainKey);

    return modifiers.join('+');
};
