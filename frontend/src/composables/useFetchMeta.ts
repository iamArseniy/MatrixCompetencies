import { DirectionEnum } from '@common/consts/sortDirectionEnum.ts';
import type { FetchMeta, FetchMetaOptions } from '@common/types/util/meta.ts';
import { ref, watch } from 'vue';
import { useRouter } from 'vue-router';

export default function useFetchMeta(options: FetchMetaOptions) {
    const fetchMeta = ref<FetchMeta>({
        page: 1,
        limit: 10,
        direction: DirectionEnum.ASC,
        sort: 'name',
        search: '',
    });
    const totalPages = ref(0);
    const router = useRouter();

    const reloadData = async () => {
        if (options.id?.value) {
            try {
                await options.onUpdateWithId(options.id.value);
            } catch (e) {
                if (options.catchRoute) await router.replace(options.catchRoute);
                options.id.value = null;
                await reloadData();
            }
        } else {
            await options.onUpdate();
        }
    };

    watch(
        () => fetchMeta,
        async () => {
            await reloadData();
        },
        { deep: true }
    );

    return { fetchMeta, totalPages, reloadData };
}
