<?php

namespace App\UseCase;

use App\Command\CreateNewVersionExerciseCommand;
use App\Command\CreateTestQuestionCommand;
use App\Entity\Exercise;
use App\Enum\ExerciseType;
use App\Repository\ExerciseRepository;
use App\Service\ExerciseService;
use App\Service\ExerciseTestQuestionService;
use App\Service\TaskQuestionService;
use App\Service\TestQuestionService;
use Doctrine\ORM\EntityManagerInterface;

class CreateNewVersionExerciseUseCase
{
    private ExerciseService $exerciseService;
    private EntityManagerInterface $em;
    private ExerciseRepository $exerciseRepository;
    private TestQuestionService $testQuestionService;
    private ExerciseTestQuestionService $exerciseTestQuestionService;
    private TaskQuestionService $taskQuestionService;

    public function __construct(
        ExerciseService             $exerciseService,
        EntityManagerInterface      $em,
        ExerciseRepository          $exerciseRepository,
        TestQuestionService         $testQuestionService,
        ExerciseTestQuestionService $exerciseTestQuestionService,
        TaskQuestionService         $taskQuestionService
    )
    {
        $this->exerciseService = $exerciseService;
        $this->em = $em;
        $this->exerciseRepository = $exerciseRepository;
        $this->testQuestionService = $testQuestionService;
        $this->exerciseTestQuestionService = $exerciseTestQuestionService;
        $this->taskQuestionService = $taskQuestionService;
    }

    public function execute(CreateNewVersionExerciseCommand $createNewVersionExerciseCommand): Exercise
    {
        $exercise = $this->em->wrapInTransaction(function () use ($createNewVersionExerciseCommand) {
            $exercise = $this->exerciseService->createNewVersionExercise($createNewVersionExerciseCommand);
            $this->em->persist($exercise);
            $this->em->flush();
            $exerciseId = $exercise->getId();
            if ($createNewVersionExerciseCommand->type == ExerciseType::TEST->value) {
                $enumType = ExerciseType::TEST;
            } else {
                $enumType = ExerciseType::TASK;
            }
            $questionCount = 0;
            $previousVersionExercise = $this->exerciseRepository->findOneBy(['id' => $createNewVersionExerciseCommand->previousVersionExerciseId]);
            if ($previousVersionExercise === null) {
                throw new \DomainException("Previous Version Exercise not found");
            }
            if ($enumType == ExerciseType::TEST) {
                $newQuestions = $createNewVersionExerciseCommand->questions['new_questions'] ?? [];
                $oldQuestions = $createNewVersionExerciseCommand->questions['old_questions'] ?? [];
                foreach ($newQuestions as $questionData) {
                    $answerOptionsData = $questionData['answer_options'];
                    $command = new CreateTestQuestionCommand(
                        text: $questionData['text'],
                        hint: $questionData['hint'] ?? null,
                        count_rights: $questionData['count_rights'] ?? 1,
                        type: $questionData['type'],
                        image: $questionData['image'] ?? null,
                        skill_id: $previousVersionExercise->getSkill()->getId(),
                        answerOptionsDryData: $questionData['answer_options'] ?? []
                    );
                    $testQuestion = $this->testQuestionService->createTestQuestionRaw($command);
                    $this->exerciseTestQuestionService->createExerciseTestQuestion($testQuestion->getId(), $exerciseId);
                    $questionCount++;
                }
                foreach ($oldQuestions as $questionData) {
                    $question = $this->testQuestionService->getTestQuestionById($questionData['id']);
                    if ($question !== null) {
                        $this->exerciseTestQuestionService->createExerciseTestQuestion($question->getId(), $exerciseId);
                        $questionCount++;
                    }
                }
                $exercise->setMaxScore($questionCount);
            } else if ($enumType == ExerciseType::TASK) {
                $exercise->setMaxScore(10);
                $taskQuestion = $createNewVersionExerciseCommand->questions['task_question'] ?? [];
                $this->taskQuestionService->createTaskQuestion(
                    exercise: $exercise,
                    name: $taskQuestion['name'],
                    text: $taskQuestion['text'],
                    hint: $taskQuestion['hint'] ?? null,
                    image: $taskQuestion['image'] ?? null

                );
            } else {
                throw new \DomainException("Type not found");
            }
            return $exercise;
        });
        $this->em->clear();
        $exerciseWithQuestions = $this->exerciseRepository->findWithTestQuestions($exercise->getId());
        return $exerciseWithQuestions;
    }
}
