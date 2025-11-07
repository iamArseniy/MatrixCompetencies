<template>
    <div class="profile-page-container">
        <InfoSkeleton v-if="profileStore.isLongLoading" />
        <div v-else class="info-container">
            <ProfileInfo
                :user="profileStore.user"
                :is-admin="isAdminLead"
                @delete="deleteImage"
                @update:user="updateImage"
            />
            <TagsInfo
                v-if="isAdminLead"
                :tags="profileStore.tags"
                :available-tags="profileStore.availableTags.length"
                :is-removing="isRemoving"
                :remove-tag-id="removeTagId"
                @add-tag="openChoiceTagDialog"
                @remove-tag="removeTag"
            />
        </div>

        <ResultsSkeleton v-if="profileStore.isLongLoading" />
        <div v-else class="user-info-container">
            <GroupCompetencies
                :competencies="profileStore.competencyGroups"
                @choice-competency="handleChoiceCompetency"
                @choice-competency-group="handleChoiceCompetencyGroup"
            />
            <div v-if="activeCompetencyCard && showTables" class="table-container">
                <TabsScores :data="profileStore.manualTable" :is-submitting="profileStore.isTableLoading" />
                <SkillsDiagrams :competencies="profileStore.competencyGroups" />
            </div>
            <TestHistoryAccordion v-if="isAdminLead" :data="profileStore.exerciseHistoryUser" />
        </div>
    </div>
</template>

<script setup lang="ts">
import GroupCompetencies from '@components/profile/GroupCompetencies.vue';
import ProfileInfo from '@components/profile/ProfileInfo.vue';
import SkillsDiagrams from '@components/profile/SkillsDiagrams.vue';
import TabsScores from '@components/profile/TabsScores.vue';
import TagsInfo from '@components/profile/TagsInfo.vue';
import TestHistoryAccordion from '@components/profile/TestHistoryAccordion.vue';
import InfoSkeleton from '@components/profile/skeletons/InfoSkeleton.vue';
import ResultsSkeleton from '@components/profile/skeletons/ResultsSkeleton.vue';
import useRole from '@composables/useRole.ts';
import { onMounted, ref } from 'vue';

import { useDialogStore } from '@/store/DialogStore';
import { useProfileStore } from '@/store/ProfileStore.ts';

const props = defineProps<{
    id?: number;
}>();

const isRemoving = ref(false);
const removeTagId = ref<number>(0);
const activeCompetencyCard = ref<number | null>(null);
const showTables = ref(true);

const profileStore = useProfileStore();
const dialogStore = useDialogStore();
const { isAdminLead, isUser } = useRole();

const profileId = props.id;

onMounted(() => {
    profileStore.getProfile(profileId);
});

const openChoiceTagDialog = () => {
    dialogStore.openDialog('choiceTag');
};

const deleteImage = async () => {
    await profileStore.deleteAvatar();
};

const updateImage = async (image: FormData) => {
    await profileStore.addAvatar(image);
};

const handleChoiceCompetency = async (competencyId: number) => {
    activeCompetencyCard.value = competencyId;

    if (isUser.value && !props.id) {
        await profileStore.getUserSkillScoresByCompetencyId(competencyId);
    } else {
        await profileStore.getAdminSkillScoresByCompetencyId(profileId, competencyId);
    }
};

const handleChoiceCompetencyGroup = (hasNoCompetencies: boolean) => {
    showTables.value = !hasNoCompetencies;
    if (hasNoCompetencies) {
        activeCompetencyCard.value = null;
        profileStore.manualTable = [];
    }
};

const removeTag = async (tagId: number) => {
    isRemoving.value = true;
    removeTagId.value = tagId;
    await profileStore.deleteUserTag(profileId, tagId);
    isRemoving.value = false;
};
</script>

<style scoped>
.profile-page-container {
    display: flex;
    flex-direction: column;
    margin: 0 auto;
    padding: 0 20px;
    width: 990px;
}
.info-container {
    display: flex;
    flex-direction: column;
    margin: 10px 20px;
}

.table-container {
    display: flex;
    flex-direction: row;
    padding: 7px 10px 0 10px;
    gap: 100px;
    margin: 10px 22px 0 22px;
}

.user-info-container {
    display: flex;
    flex-direction: column;
    margin: 0 20px;
}

@media (max-width: 1100px) {
    .profile-page-container {
        padding: 0;
        width: 100%;
    }

    .table-container {
        flex-direction: column;
        align-items: center;
        gap: 10px;
        margin: 2px 2px;
        width: 100%;
    }
}

@media (max-width: 768px) {
    .info-container,
    .table-container,
    .user-info-container {
        margin: 0 5px 0 0;
    }
}

@media (max-width: 480px) {
    .profile-page-container {
        width: 100%;
        padding: 0 8px 0 7px;
        box-sizing: border-box;
        overflow-x: hidden;
        margin-right: 10px;
    }

    .info-container,
    .table-container,
    .user-info-container {
        margin: 0 5px 0 0;
    }

    .table-container {
        flex-direction: column;
        gap: 15px;
        margin-top: 2px;
    }
}
</style>
