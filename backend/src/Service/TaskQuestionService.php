<?php

namespace App\Service;

use App\Entity\Exercise;
use App\Entity\TaskQuestion;
use App\Enum\ExerciseType;
use App\Repository\TaskQuestionRepository;
use App\Util\PaginationUtil;
use App\Util\SearchUtil;
use App\Util\SortUtil;
use DomainException;
use Symfony\Component\HttpFoundation\Request;

class TaskQuestionService
{
    private TaskQuestionRepository $taskQuestionRepository;
    private PaginationUtil $paginationUtil;
    private SortUtil $sortUtil;
    private SearchUtil $searchUtil;

    public function __construct(TaskQuestionRepository $taskQuestionRepository, PaginationUtil $paginationUtil, SortUtil $sortUtil, SearchUtil $searchUtil)
    {
        $this->taskQuestionRepository = $taskQuestionRepository;
        $this->paginationUtil = $paginationUtil;
        $this->sortUtil = $sortUtil;
        $this->searchUtil = $searchUtil;
    }

    public function createTaskQuestion(
        Exercise $exercise,
        string $name,
        string $text,
        ?string $hint = null,
        ?string $image = null
    ): TaskQuestion
    {

        if ($exercise->getType() !== ExerciseType::TASK){
            throw new \DomainException("Cannot add TaskQuestion to non-task Exercise");
        }

        if (!$exercise->getTaskQuestions()->isEmpty()){
            throw new \DomainException("A Task Question already exists for this Exercise");
        }
        $taskQuestion = new TaskQuestion();
        $taskQuestion
            ->setExercise($exercise)
            ->setName($name)
            ->setText($text)
            ->setHint($hint)
            ->setImage($image)
            ->setIsActive(true);

        $this->taskQuestionRepository->save($taskQuestion);
        return $taskQuestion;
    }

    public function updateTaskQuestion(
        TaskQuestion $taskQuestion,
        ?string $name = null,
        ?string $hint = null,
    ): TaskQuestion
    {
        if ($name === null && $hint === null){
            throw new \DomainException("Nothing to update: name or hint required");
        }

        if ($name !== null) {
            $name = trim($name);
            if ($name === '') {
                throw new DomainException('Name cannot be empty');
            }
            $taskQuestion->setName($name);
        }

        if ($hint !== null) {
            $hint = trim($hint);
            if ($hint === '') {
                throw new DomainException('Hint cannot be empty');
            }
            $taskQuestion->setHint($hint);
        }

        $this->taskQuestionRepository->update($taskQuestion);

        return $taskQuestion;
    }

    public function deleteTaskQuestion(TaskQuestion $taskQuestion): void
    {
        $this->taskQuestionRepository->delete($taskQuestion);
    }

    public function makeInactive(TaskQuestion $taskQuestion): void
    {
        $taskQuestion->setIsActive(false);
        $this->taskQuestionRepository->update($taskQuestion);
    }

    public function getAllTaskQuestion(): array
    {
        return $this->taskQuestionRepository->findAll();
    }

    public function getAllActiveTaskQuestion(Request $request): array
    {
        $qb = $this->taskQuestionRepository->createActiveSkillQueryBuilder();

        $this->searchUtil->search($request, $qb, [
            'name',
            'text',
            'hint',
        ]);

        $this->sortUtil->sort($request, $qb);

        return $this->paginationUtil->paginate($request, $qb);
    }

    public function getTaskQuestionById(int $id): ?TaskQuestion
    {
        return $this->taskQuestionRepository->findOneBy(['id'=>$id,'isActive' => true]);
    }

    public function getTaskQuestionByExerciseAndId(Exercise $exercise, int $id): ?TaskQuestion
    {
        return $this->taskQuestionRepository->findOneBy(['exercise'=>$exercise,'id'=>$id,'isActive' => true]);
    }

    public function getAllByExercise(Exercise $exercise): array
    {
        return $this->taskQuestionRepository->findBy(['exercise'=>$exercise]);
    }
}
