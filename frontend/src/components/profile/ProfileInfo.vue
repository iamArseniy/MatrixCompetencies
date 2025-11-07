<template>
    <div class="profile-container">
        <div class="profile-header">
            <div class="photo-container">
                <div
                    class="photo-wrapper"
                    @mouseenter="!isAdmin && (showUploadLabel = true)"
                    @mouseleave="!isAdmin && (showUploadLabel = false)"
                    @click="!isAdmin && openFileDialog()"
                >
                    <AvatarSkeleton v-if="profileStore.isAvatarLoading" />
                    <ProfileAvatar v-else :user="user" :size="avatarSize" />
                    <div v-if="showUploadLabel" class="upload-label"><Upload /></div>
                </div>
                <LUButton
                    v-if="user.image && !isAdmin"
                    class="delete-button"
                    variant="ghost"
                    size="icon"
                    @click="deleteImg"
                >
                    <Trash2 class="h-4 w-4" />
                </LUButton>
                <input
                    v-if="!isAdmin"
                    ref="fileInput"
                    type="file"
                    accept="image/*"
                    class="input"
                    @change="handleFileUpload"
                />
            </div>
            <div class="user-info">
                <h2 class="user-name">{{ user.lastName + ' ' + user.firstName + ' ' + user.patronymic }}</h2>
                <div class="user-details">
                    <div>
                        <span class="detail-text">Отдел: {{ user.department?.name ? user.department.name : '-' }}</span>
                        <br />
                        <span class="detail-text">Должность: {{ user.position }}</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>

<script setup lang="ts">
import type { IUser } from '@common/types/IUser.ts';
import ProfileAvatar from '@components/profile/ProfileAvatar.vue';
import AvatarSkeleton from '@components/profile/skeletons/AvatarSkeleton.vue';
import { LUButton } from '@lu';
import { useMediaQuery } from '@vueuse/core';
import { Trash2, Upload } from 'lucide-vue-next';
import { computed, ref } from 'vue';

import { useProfileStore } from '@/store/ProfileStore.ts';

const props = defineProps<{
    user: IUser;
    isAdmin?: boolean;
}>();
const profileStore = useProfileStore();

const emit = defineEmits(['update:user', 'delete']);

const showUploadLabel = ref(false);
const fileInput = ref<HTMLInputElement | null>(null);

const deleteImg = () => {
    emit('delete');
};

const openFileDialog = () => {
    fileInput.value?.click();
};

const handleFileUpload = (event: Event) => {
    const input = event.target as HTMLInputElement;
    const file = input.files?.[0];

    if (file) {
        const formData = new FormData();
        formData.append('image', file);
        emit('update:user', formData);
    }
};

const isMobile = useMediaQuery('(max-width: 480px)');

const avatarSize = computed(() => (isMobile.value ? 80 : 120));
</script>

<style scoped>
.input {
    display: none;
}
.profile-header {
    display: flex;
    flex-direction: row;
    align-items: flex-start;
}

.photo-container {
    position: relative;
    margin: 16px 16px 16px 40px;
}

.photo-wrapper {
    position: relative;
    width: 120px;
    height: 120px;
}

.upload-label {
    display: flex;
    position: absolute;
    bottom: 0;
    left: 0;
    right: 0;
    width: 120px;
    height: 120px;
    background-color: var(--sidebar-ring);
    color: var(--sidebar-accent);
    align-items: center;
    justify-content: center;
    border-radius: 56px;
    font-size: 14px;
}

.delete-button {
    position: absolute;
    top: 0;
    right: 0;
    background-color: var(--popover);
    border-radius: 50%;
    width: 24px;
    height: 24px;
    padding: 0;
}

.delete-button:hover {
    background-color: var(--delete-button);
}

.user-info {
    margin-left: 20px;
    margin-top: 20px;
}

.user-name {
    font-size: 36px;
    line-height: 1;
    margin-bottom: 8px;
}

.user-details {
    display: flex;
    flex-direction: row;
    align-items: center;
}

.detail-text {
    font-size: 18px;
    line-height: 1.5;
}
.profile-container {
    margin-top: 10px;
}

@media (max-width: 480px) {
    .user-info {
        margin-left: 0;
    }
    .profile-container {
        margin: 0;
    }
    .user-name {
        font-size: 16px;
        margin-bottom: 4px;
        font-weight: 500;
    }
    .detail-text {
        font-size: 14px;
        font-weight: 400;
    }
    .upload-label {
        width: 80px;
        height: 80px;
    }
    .photo-wrapper {
        width: 80px;
        height: 80px;
        margin-bottom: 5px;
    }

    .photo-container {
        margin: 15px 15px 0 15px;
    }
}
</style>
