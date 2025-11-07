export interface SelectOption {
    value?: number;
    label: string;
}

export interface MappableItem {
    id: number;
    name?: string;
    [key: string]: any;
}
