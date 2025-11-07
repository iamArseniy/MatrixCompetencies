import type { SkillScore } from '@common/types/skillScore.ts';

export function mapToSkillScore(apiData: any): SkillScore {
    return {
        id: apiData.score?.id ?? 0,
        score: apiData.score?.score ?? undefined,
        skill: {
            id: apiData.skill.id,
            name: apiData.skill.name,
            dynamics: apiData.skill.dynamics,
            manual_dynamics: apiData.skill.manual_dynamics,
        },
        comment: apiData.score?.lead_mark_comment ?? undefined,
        userScore: apiData.score?.user_mark ? Number(apiData.score.user_mark) : undefined,
        leadScore: apiData.score?.lead_mark ? Number(apiData.score.lead_mark) : undefined,
        status: getStatus(apiData),
        results: apiData.results
            ? Object.entries(apiData.results).map(([name, res]: [string, any]) => ({
                  name: name,
                  id: res.id,
                  user_score: res.user_score,
              }))
            : [],
    };
}

const getStatus = (apiData: any) => {
    if (apiData.score?.is_user_mark_accepted === true) return 'Подтверждено';
    else if (apiData.score?.is_user_mark_accepted === null) return undefined;
    else return 'Ожидает подтверждения';
};
