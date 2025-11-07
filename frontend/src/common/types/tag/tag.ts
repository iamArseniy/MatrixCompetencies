export type Tag = {
    id: number;
    name: string;
    description?: string;
};

export type TagPayload = {
    name: string;
    description?: string;
};
