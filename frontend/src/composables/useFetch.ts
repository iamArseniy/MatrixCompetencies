import { computed, ref } from 'vue';

const fetch = async (request: any) => {
    try {
        const response = await request();
        return { response, err: '' };
    } catch (e: unknown) {
        const err = (e as string) ?? 'Произошла неизвестная ошибка.';
        return { response: null, err };
    }
};

export function useFetch() {
    const activeRequests = ref(0);
    const error = ref('');
    const isLoading = computed(() => activeRequests.value > 0);

    const makeRequest = async (request: any, rethrowError?: boolean) => {
        error.value = '';
        activeRequests.value += 1;
        const { response, err } = await fetch(request);
        activeRequests.value -= 1;
        error.value = err;
        if (err && rethrowError) throw new Error(err);

        return response;
    };

    const resetFetch = () => {
        activeRequests.value = 0;
        error.value = '';
    };

    return { isLoading, error, makeRequest, resetFetch };
}
