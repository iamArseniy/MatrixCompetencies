<?php

namespace App\Service;

use App\Entity\Exercise;
use App\Entity\ExerciseTestQuestion;
use App\Entity\TestQuestion;
use App\Repository\ExerciseRepository;
use App\Repository\ExerciseTestQuestionRepository;
use App\Repository\TestQuestionRepository;

class ExerciseTestQuestionService
{
    private ExerciseTestQuestionRepository $exerciseTestQuestionRepository;
    private TestQuestionRepository $testQuestionRepository;
    private ExerciseRepository $exerciseRepository;

    public function __construct(ExerciseTestQuestionRepository $exerciseTestQuestionRepository,  TestQuestionRepository $testQuestionRepository,  ExerciseRepository $exerciseRepository)
    {
        $this->exerciseTestQuestionRepository = $exerciseTestQuestionRepository;
        $this->testQuestionRepository = $testQuestionRepository;
        $this->exerciseRepository = $exerciseRepository;
    }

    public function getExerciseTestQuestion(int $testQuestionId, int $exerciseId): ExerciseTestQuestion
    {
        return $this->exerciseTestQuestionRepository->findOneBy(['testQuestion' => $testQuestionId, 'exerciseId' => $exerciseId]);
    }

    public function getExerciseTestQuestionsByTestQuestionId(int $testQuestionId): array
    {
        return $this->exerciseTestQuestionRepository->findBy(['testQuestion' => $testQuestionId]);
    }
    public function getExerciseTestQuestionsByExerciseId(int $exerciseId): array
    {
        return $this->exerciseTestQuestionRepository->findOneBy(['exerciseId' => $exerciseId]);
    }
    public function makeInactive(ExerciseTestQuestion $exerciseTestQuestion): void
    {
        $exerciseTestQuestion->setIsActive(false);
        $this->exerciseTestQuestionRepository->update($exerciseTestQuestion);
    }
    public function createExerciseTestQuestion(
        int $testQuestionId,
        int $exerciseId,
    ): ExerciseTestQuestion
    {
        $exerciseTestQuestion = new ExerciseTestQuestion();
        $testQuestion = $this->testQuestionRepository->findOneBy(['id' => $testQuestionId, 'isActive' => true]);
        if ($testQuestion===null) {
            throw new \DomainException("test question not found");
        }
        $exercise = $this->exerciseRepository->findOneBy(['id' => $exerciseId, 'isActive' => true]);
        if ($exercise===null) {
            throw new \DomainException("exercise not found");
        }
        $exerciseTestQuestion->setExercise($exercise);
        $exerciseTestQuestion->setTestQuestion($testQuestion);
        $exerciseTestQuestion->setIsActive(true);
        $this->exerciseTestQuestionRepository->save($exerciseTestQuestion);
        return $exerciseTestQuestion;
    }

    public function getExerciseTestQuestionByExerciseAndTestQuestion(Exercise $exercise, TestQuestion $testQuestion): ?ExerciseTestQuestion
    {
        return $this->exerciseTestQuestionRepository->findOneBy(['exercise' => $exercise, 'testQuestion' => $testQuestion, 'isActive' => true]);
    }

    public function getAllByTestQuestion(TestQuestion $testQuestion): array
    {
        return $this->exerciseTestQuestionRepository->findBy(['testQuestion' => $testQuestion]);
    }
}
