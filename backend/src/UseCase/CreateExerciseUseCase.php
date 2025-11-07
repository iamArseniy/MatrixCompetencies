<?php

namespace App\UseCase;

use App\Command\CreateExerciseCommand;
use App\Command\CreateTestQuestionCommand;
use App\Entity\Exercise;
use App\Enum\ExerciseType;
use App\Repository\ExerciseRepository;
use App\Service\ExerciseService;
use App\Service\ExerciseTestQuestionService;
use App\Service\TaskQuestionService;
use App\Service\TestQuestionService;
use Doctrine\ORM\EntityManagerInterface;

class CreateExerciseUseCase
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

    public function execute(CreateExerciseCommand $createExerciseCommand): Exercise
    {
        $exercise = $this->em->wrapInTransaction(function () use ($createExerciseCommand) {
            $exercise = $this->exerciseService->createExercise($createExerciseCommand);
            $this->em->persist($exercise);
            $this->em->flush();
            $exerciseId = $exercise->getId();
            if ($createExerciseCommand->type == ExerciseType::TEST->value) {
                $enumType = ExerciseType::TEST;
            } else {
                $enumType = ExerciseType::TASK;
            }
            $questionCount = 0;

            if ($enumType == ExerciseType::TEST) {
                $newQuestions = $createExerciseCommand->questions['new_questions'] ?? [];
                $oldQuestions = $createExerciseCommand->questions['old_questions'] ?? [];

                foreach ($newQuestions as $questionData) {
                    $command = new CreateTestQuestionCommand(
                        text: $questionData['text'],
                        hint: $questionData['hint'] ?? null,
                        count_rights: $questionData['count_rights'] ?? 1,
                        type: $questionData['type'],
                        image: $questionData['image'] ?? null,
                        skill_id: $createExerciseCommand->skillId,
                        answerOptionsDryData: $questionData['answer_options'] ?? []
                    );
                    $testQuestion = $this->testQuestionService->createTestQuestionRaw($command);
                    $this->exerciseTestQuestionService->createExerciseTestQuestion(
                        $testQuestion->getId(),
                        $exerciseId
                    );
                    $questionCount++;
                }

                foreach ($oldQuestions as $questionData) {
                    $question = $this->testQuestionService->getTestQuestionById($questionData['id']);
                    if (!$question) {
                        throw new \DomainException("Test question with id {$questionData['id']} not found");
                    }
                    $this->exerciseTestQuestionService->createExerciseTestQuestion(
                        $question->getId(),
                        $exerciseId
                    );
                    $questionCount++;
                }

                $exercise->setMaxScore($questionCount);
            } elseif ($enumType == ExerciseType::TASK) {
                $exercise->setMaxScore(10);
                $taskQuestion = $createExerciseCommand->questions['task_question'] ?? [];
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
