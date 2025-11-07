import type { CompetencyGroup } from '@common/types/competencyGroup/competencyGroup.ts';
import type { ExerciseHistory } from '@common/types/exerciseHistory.ts';
import { mapToSkillScore } from '@common/types/mapToSkillScore.ts';
import type { SkillScore } from '@common/types/skillScore.ts';
import type { Tag } from '@common/types/tag/tag.ts';
import { useFetch } from '@composables/useFetch.ts';
import { useSelectOptions } from '@composables/useSelectOptions.ts';
import { defineStore } from 'pinia';
import { computed, ref } from 'vue';

import ProfileApi from '@/api/requests/profile.ts';
import UserApi from '@/api/requests/user.ts';
import type { IUser } from '@/common/types/IUser.ts';
import { useAuthStore } from '@/store/AuthStore.ts';
import { useTagsStore } from '@/store/TagStore.ts';

export const useProfileStore = defineStore('user', () => {
    const user = ref<IUser>({
        lastName: '',
        firstName: '',
    } as IUser);

    const authStore = useAuthStore();
    const tagsStore = useTagsStore();

    const exerciseHistoryUser = ref<ExerciseHistory[]>([]);
    const competencyGroups = ref<CompetencyGroup[]>([]);
    const manualTable = ref<SkillScore[]>([]);
    const tags = ref<Tag[]>([]);
    const lastSelectedCompetencyId = ref<number | null>(null);

    const isLongLoading = ref(false);
    const { isLoading, error, makeRequest } = useFetch();
    const { isLoading: isTableLoading, makeRequest: makeTableRequest } = useFetch();
    const { isLoading: isAvatarLoading, makeRequest: makeAvatarRequest } = useFetch();

    const reloadManualTableData = async () => {
        if (!lastSelectedCompetencyId.value || !user.value?.id) return;

        const userId = user.value.id;
        const competencyId = lastSelectedCompetencyId.value;
        const viewingOwnProfile = userId === authStore.user.id;

        if (viewingOwnProfile) {
            await getUserSkillScoresByCompetencyId(competencyId);
        } else {
            await getAdminSkillScoresByCompetencyId(userId, competencyId);
        }
    };

    const getProfile = async (id?: number) => {
        isLongLoading.value = true;
        const selectedId = id ?? authStore.user.id;
        if (id) {
            const response = await makeRequest(() => UserApi.getUserById(id));
            if (response) {
                user.value = response.data;
            }
            await getUserTags(selectedId);
            await tagsStore.getAllTags();
            await getAllExerciseRunsForUser(selectedId);
        } else {
            const response = await makeRequest(() => UserApi.getCurrentUser());
            if (response) {
                user.value = response.data;
            }
        }
        await getUserCompetencyGroup(selectedId);
        isLongLoading.value = false;
    };

    const getUserById = async (id: number) => {
        const response = await makeRequest(() => UserApi.getUserById(id));
        if (response) {
            user.value = response.data;
        }
    };

    const availableTags = computed(() => {
        return tagsStore.allTags.filter((tag) => !tags.value.some((userTag) => userTag.id === tag.id));
    });

    const availableTagsForSelect = useSelectOptions(availableTags);

    const getUserTags = async (id: number) => {
        const response = await makeRequest(() => ProfileApi.getUserTags(id));
        if (response) {
            tags.value = response.data;
        }
    };

    const addAvatar = async (image: FormData) => {
        await makeAvatarRequest(() => ProfileApi.addAvatar(image));
        await authStore.updateUser();
        const response = await UserApi.getCurrentUser();
        if (response) {
            user.value = response.data;
        }
    };

    const deleteAvatar = async () => {
        await makeAvatarRequest(() => ProfileApi.deleteAvatar());
        await authStore.updateUser();
        const response = await UserApi.getCurrentUser();
        if (response) {
            user.value = response.data;
        }
    };

    const getUserCompetencyGroup = async (id: number) => {
        const response = await makeTableRequest(() => ProfileApi.getUserCompetencyGroup(id));
        if (response) {
            competencyGroups.value = response.data;
        }
    };

    const getUserSkillScoresByCompetencyId = async (competencyId: number) => {
        lastSelectedCompetencyId.value = competencyId;
        const response = await makeTableRequest(() => ProfileApi.getUserSkillScoresByCompetencyId(competencyId));
        if (response?.data) {
            manualTable.value = response.data.map(mapToSkillScore);
        } else {
            manualTable.value = [];
        }
    };

    const getAdminSkillScoresByCompetencyId = async (userId: number, competencyId: number) => {
        lastSelectedCompetencyId.value = competencyId;
        const response = await makeTableRequest(() =>
            ProfileApi.getAdminSkillScoresByCompetencyId(userId, competencyId)
        );
        if (response?.data) {
            manualTable.value = response.data.map(mapToSkillScore);
        } else {
            manualTable.value = [];
        }
    };

    const setUserMark = async (id: number, skillId: number, userMark?: number) => {
        await makeTableRequest(() => ProfileApi.setUserMark(id, skillId, userMark));
        await reloadManualTableData();
    };

    const setLeadMark = async (id: number, skillId: number, data: { leadMark?: number; leadMarkComment?: string }) => {
        await makeTableRequest(() => UserApi.setLeadMark(id, skillId, data));
        await reloadManualTableData();
    };

    const getAllExerciseRunsForUser = async (id: number) => {
        const response = await makeRequest(() => UserApi.getAllExerciseRunsForUser(id));
        if (response) {
            exerciseHistoryUser.value = response.data;
        }
    };

    const updatePassword = async (password: string) => {
        await makeRequest(() => ProfileApi.updatePassword(password));
    };

    const deleteUserTag = async (id: number, tagId: number) => {
        await makeRequest(() => ProfileApi.removeUserTag(id, tagId));
        await getUserTags(id);
    };

    const addUserTag = async (id: number, tagId: number) => {
        await makeRequest(() => ProfileApi.addUserTag(id, tagId));
        await getUserTags(id);
    };

    return {
        user,
        isLoading,
        isLongLoading,
        isAvatarLoading,
        isTableLoading,
        error,
        tags,
        availableTags,
        availableTagsForSelect,
        competencyGroups,
        manualTable,
        exerciseHistoryUser,
        getProfile,
        deleteUserTag,
        addUserTag,
        addAvatar,
        deleteAvatar,
        getUserCompetencyGroup,
        getUserSkillScoresByCompetencyId,
        getAdminSkillScoresByCompetencyId,
        setUserMark,
        setLeadMark,
        getAllExerciseRunsForUser,
        updatePassword,
    };
});
