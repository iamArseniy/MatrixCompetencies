import api from '../base.ts';

export default class TestQuestionsApi {
    static async getAllTestQuestions() {
        return api.get('test-questions');
    }
}
