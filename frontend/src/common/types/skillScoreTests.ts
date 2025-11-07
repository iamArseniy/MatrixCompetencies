export interface SkillScoreTests {
    id: number;
    score?: number;
    skill: string;
    tests?: {
        score: number;
        name: string;
    }[];
}
