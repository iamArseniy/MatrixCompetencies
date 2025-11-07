import type { CompetencyGroup } from '@common/types/competencyGroup/competencyGroup.ts';
import type { SkillScore } from '@common/types/skillScore.ts';
import type { Tag } from '@common/types/tag/tag.ts';

import api from '@/api/base.ts';

export default class ProfileApi {
    static async addAvatar(image: FormData) {
        return api.post(`upload/avatar`, image, {
            headers: {
                'Content-Type': 'multipart/form-data',
            },
        });
    }
    static async deleteAvatar() {
        return api.delete(`detach/avatar`);
    }

    static async setUserMark(userId: number, skillId: number, userMark?: number) {
        return api.post(`user-skill-scores/users/${userId}/skills/${skillId}/set-user-mark`, { userMark });
    }

    static async getUserTags(id: number) {
        return api.get<Tag[]>(`users/${id}/tags`);
    }
    static async addUserTag(id: number, tagId: number) {
        return api.post<Tag>(`users/${id}/tags/add/${tagId}`);
    }
    static async removeUserTag(id: number, tagId: number) {
        return api.delete(`users/${id}/tags/remove/${tagId}`);
    }

    static async getUserCompetencyGroup(id: number) {
        return api.get<CompetencyGroup[]>(`users/${id}/competency-groups`);
    }

    static async getUserSkillScoresByCompetencyId(competencyId: number) {
        return api.get<SkillScore[]>(`users/skill-scores/competency/${competencyId}`);
    }
    static async getAdminSkillScoresByCompetencyId(userId: number, competencyId: number) {
        return api.get<SkillScore[]>(`users/${userId}/skill-scores/competency/${competencyId}`);
    }

    static async updatePassword(password: string) {
        return api.post(`users/update-password`, { password });
    }
}
