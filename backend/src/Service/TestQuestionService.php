<?php
namespace App\Service;

use App\Command\CreateTestQuestionCommand;
use App\Entity\Department;
use App\Entity\TestQuestion;
use App\Enum\TestQuestionType;
use App\Repository\SkillRepository;
use App\Repository\TestQuestionRepository;
use App\Util\FilterUtil;
use App\Util\PaginationUtil;
use App\Util\SearchUtil;
use App\Util\SortUtil;
use Symfony\Component\HttpFoundation\Request;

class TestQuestionService
{
    private TestQuestionRepository $testQuestionRepository;
    private SkillRepository $skillRepository;
    private AnswerOptionService $answerOptionService;
    private ExerciseTestQuestionService $exerciseTestQuestionService;
    private PaginationUtil $paginationUtil;
    private SearchUtil $searchUtil;
    private SortUtil $sortUtil;

    private FilterUtil $filterUtil;
    public function __construct(TestQuestionRepository $testQuestionRepository, SkillRepository $skillRepository, AnswerOptionService $answerOptionService, ExerciseTestQuestionService $exerciseTestQuestionService, PaginationUtil $paginationUtil, SearchUtil $searchUtil, SortUtil $sortUtil,  FilterUtil $filterUtil)
    {
        $this->testQuestionRepository = $testQuestionRepository;
        $this->skillRepository = $skillRepository;
        $this->answerOptionService = $answerOptionService;
        $this->paginationUtil = $paginationUtil;
        $this->searchUtil = $searchUtil;
        $this->sortUtil = $sortUtil;
        $this->filterUtil = $filterUtil;
        $this->exerciseTestQuestionService = $exerciseTestQuestionService;
    }
    //для отдельного создания внутри транзакции
    public function createTestQuestion(
        CreateTestQuestionCommand $createTestQuestionCommand,
    ): TestQuestion
    {
        $skill = $this->skillRepository->findOneBy(['id' => $createTestQuestionCommand->skill_id, 'isActive' => true]);
        if ($skill===null){
            throw new \DomainException("Skill not found");
        }
        $testQuestion = new TestQuestion();
        $testQuestion->setText($createTestQuestionCommand->text);
        $testQuestion->setHint($createTestQuestionCommand->hint);
        $testQuestion->setCountRights($createTestQuestionCommand->count_rights);
        $testQuestion->setIsActive(true);
        if ($createTestQuestionCommand->type == TestQuestionType::RADIO_BUTTON->value){
            $testQuestion->setType(TestQuestionType::RADIO_BUTTON);
        } else if ($createTestQuestionCommand->type == TestQuestionType::CHECKBOX->value){
            $testQuestion->setType(TestQuestionType::CHECKBOX);
        } else if ($createTestQuestionCommand->type == TestQuestionType::INPUT->value){
            $testQuestion->setType(TestQuestionType::INPUT);
        } else {
            throw new \DomainException('Invalid Question type');
        }
        $testQuestion->setImage($createTestQuestionCommand->image);
        $testQuestion->setSkill($skill);
        return $testQuestion;
    }

    //обычный метод создания. Используется в ExerciseUseCase внутри его транзакции.
    public function createTestQuestionRaw(
        CreateTestQuestionCommand $createTestQuestionCommand,
    ): TestQuestion
    {
        if (empty($createTestQuestionCommand->text)) {
            throw new \DomainException('Поле "text" обязательно для заполнения.');
        }

        if (empty($createTestQuestionCommand->type)) {
            throw new \DomainException('Поле "type" обязательно для заполнения.');
        }

        $allowedTypes = array_column(TestQuestionType::cases(), 'value');
        if (!in_array($createTestQuestionCommand->type, $allowedTypes, true)) {
            throw new \DomainException('Недопустимый тип вопроса. Допустимые значения: ' . implode(', ', $allowedTypes));
        }

        if ($createTestQuestionCommand->count_rights < 1) {
            throw new \DomainException('Поле "count_rights" должно быть больше или равно 1.');
        }

        $skill = $this->skillRepository->findOneBy(['id' => $createTestQuestionCommand->skill_id, 'isActive' => true]);
        if ($skill===null){
            throw new \DomainException("Skill not found");
        }
        $testQuestion = new TestQuestion();
        $testQuestion->setText($createTestQuestionCommand->text);
        $testQuestion->setHint($createTestQuestionCommand->hint);
        $testQuestion->setCountRights($createTestQuestionCommand->count_rights);
        $testQuestion->setIsActive(true);
        if ($createTestQuestionCommand->type == TestQuestionType::RADIO_BUTTON->value){
            $testQuestion->setType(TestQuestionType::RADIO_BUTTON);
        } else if ($createTestQuestionCommand->type == TestQuestionType::CHECKBOX->value){
            $testQuestion->setType(TestQuestionType::CHECKBOX);
        } else if ($createTestQuestionCommand->type == TestQuestionType::INPUT->value){
            $testQuestion->setType(TestQuestionType::INPUT);
        } else {
            throw new \DomainException('Invalid Question type');
        }
        $testQuestion->setImage($createTestQuestionCommand->image);
        $testQuestion->setSkill($skill);
        $this->testQuestionRepository->save($testQuestion);
        $testQuestionId = $testQuestion->getId();
        $answerOptions = $this->answerOptionService->createPackAnswerOptions($createTestQuestionCommand->answerOptionsDryData, $testQuestionId);

        foreach ($answerOptions as $answerOption) {
            $testQuestion->addAnswerOption($answerOption);
        }
        $this->testQuestionRepository->save($testQuestion);
        return $testQuestion;
    }
    public function updateTestQuestion(
        TestQuestion $testQuestion, array $data
    ): TestQuestion
    {
        if (isset($data['text']) && !empty(trim($data['text']))){
            $testQuestion->setText($data['text']);
        }
        if (isset($data['hint']) && !empty(trim($data['hint']))){
            $testQuestion->setHint($data['hint']);
        }
        if (isset($data['count_rights']) && !empty(trim($data['count_rights']))){
            $testQuestion->setCountRights($data['count_rights']);
        }
        if (isset($data['image']) && !empty(trim($data['image']))){
            $testQuestion->setImage($data['image']);
        }
        $this->testQuestionRepository->update($testQuestion);
        return $testQuestion;
    }

    public function deleteTestQuestion(TestQuestion $testQuestion): void
    {
        $this->testQuestionRepository->delete($testQuestion);
    }

    public function makeInactive(TestQuestion $testQuestion): void
    {
        $testQuestion->setIsActive(false);
        $exerciseTestQuestions = $this->exerciseTestQuestionService->getAllByTestQuestion($testQuestion);
        foreach ($exerciseTestQuestions as $exerciseTestQuestion) {
            $this->exerciseTestQuestionService->makeInactive($exerciseTestQuestion);
        }
        $this->testQuestionRepository->update($testQuestion);
    }
    public function getAllActiveTestQuestions(Request $request): array
    {
        $qb = $this->testQuestionRepository->createActiveTestQuestionQueryBuilder();

        $this->filterUtil->filter($request, $qb,[
            'type',
            'countRights',
        ]);

        $this->searchUtil->search($request, $qb, [
            'text',
            'hint',
        ]);

        $this->sortUtil->sort($request, $qb);

        return $this->paginationUtil->paginate($request, $qb);
    }
    public function getAllTestQuestionsBySkills(array $skills, Request $request): array
    {

        $qb = $this->testQuestionRepository->createActiveTestQuestionBySkillsQueryBuilder($skills);

        $this->filterUtil->filter($request, $qb,[
            'type',
            'countRights',
        ]);

        $this->searchUtil->search($request, $qb, [
            'text',
            'hint',
        ]);

        $this->sortUtil->sort($request, $qb);

        return $this->paginationUtil->paginate($request, $qb);
    }

    public function getTestQuestionById(int $id): ?TestQuestion
    {
        return $this->testQuestionRepository->findOneBy(['id'=>$id,'isActive' => true]);
    }

    public function getRandomQuestions(int $skill_id): array
    {
        $skill = $this->skillRepository->findOneBy(['id' => $skill_id, 'isActive' => true]);
        if ($skill === null) {
            throw new \DomainException("Skill not found");
        }
        $testQuestions = $this->testQuestionRepository->findBy(['skill' => $skill, 'isActive' => true]);
        return $testQuestions;
    }
}
