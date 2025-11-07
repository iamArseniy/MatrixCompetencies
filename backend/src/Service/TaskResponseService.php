<?php

namespace App\Service;

use App\Entity\ExerciseRun;
use App\Entity\TaskQuestion;
use App\Entity\TaskResponse;
use App\Entity\User;
use App\Repository\TaskResponseRepository;
use App\Repository\UserRepository;
use App\Util\FilterUtil;
use App\Util\PaginationUtil;
use App\Util\SearchUtil;
use App\Util\SortUtil;
use Symfony\Component\HttpFoundation\Request;

class TaskResponseService
{
    private TaskResponseRepository $taskResponseRepository;
    private PaginationUtil $paginationUtil;
    private SortUtil $sortUtil;
    private SearchUtil $searchUtil;
    private FilterUtil $filterUtil;
    public function __construct(
        TaskResponseRepository $taskResponseRepository,
        PaginationUtil $paginationUtil,
        SortUtil $sortUtil,
        SearchUtil $searchUtil,
        FilterUtil $filterUtil
    ){
        $this->taskResponseRepository = $taskResponseRepository;
        $this->paginationUtil = $paginationUtil;
        $this->sortUtil = $sortUtil;
        $this->searchUtil = $searchUtil;
        $this->filterUtil = $filterUtil;
    }

    public function createTaskResponse(
        ExerciseRun $exerciseRun,
        TaskQuestion $taskQuestion,
        string $userAnswer,
        ?string $comment = null
    ): TaskResponse{
        $taskResponse = new TaskResponse();
        $taskResponse
            ->setExerciseRun($exerciseRun)
            ->setTaskQuestion($taskQuestion)
            ->setUserAnswer($userAnswer)
            ->setComment($comment)
            ->setUpdatedAt(new \DateTimeImmutable());

        $this->taskResponseRepository->save($taskResponse);

        return $taskResponse;
    }
    public function updateTaskResponse(TaskResponse $taskResponse, array $data): TaskResponse
    {
        if (isset($data['userAnswer']) && !empty(trim($data['userAnswer']))) {
            $taskResponse->setUserAnswer($data['userAnswer']);
        }
        if (isset($data['score'])) {
            $taskResponse->setScore($data['score']);
        }
        if (isset($data['comment']) && !empty(trim($data['comment']))) {
            $taskResponse->setComment($data['comment']);
        }

        $this->taskResponseRepository->update($taskResponse);

        return $taskResponse;
    }


    public function deleteTaskResponse(TaskResponse $taskResponse): void
    {
        $this->taskResponseRepository->delete($taskResponse);
    }

    public function getTaskResponseById(int $id): ?TaskResponse
    {
        return $this->taskResponseRepository->find($id);
    }

    public function getAllTaskResponses(Request $request): array
    {
        $qb = $this->taskResponseRepository->createResponseQueryBuilder();

        $this->filterUtil->filter($request, $qb,[
            'score',
        ]);

        $this->searchUtil->search($request, $qb, [
            'comment',
        ]);

        $this->sortUtil->sort($request, $qb);

        return $this->paginationUtil->paginate($request, $qb);
    }

    public function getResponsesByExerciseRun(ExerciseRun $exerciseRun): array
    {
        return $this->taskResponseRepository->findBy(['exerciseRun' => $exerciseRun]);
    }

    public function getResponsesByTaskQuestionForUser(User $user, TaskQuestion $taskQuestion): array
    {
        return $this->taskResponseRepository->findByTaskQuestionForUser($user, $taskQuestion);
    }

    public function getTaskResponseByExerciseRunAndTaskQuestion(ExerciseRun $exerciseRun, TaskQuestion $taskQuestion): ?TaskResponse
    {
        return $this->taskResponseRepository->findOneBy(['exerciseRun' => $exerciseRun, 'taskQuestion' => $taskQuestion]);
    }
}
