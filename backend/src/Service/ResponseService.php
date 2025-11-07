<?php

namespace App\Service;

use App\Entity\ExerciseRun;
use App\Entity\Response;
use App\Entity\TestQuestion;
use App\Entity\User;
use App\Repository\ResponseRepository;
use App\Repository\UserRepository;
use App\Util\FilterUtil;
use App\Util\PaginationUtil;
use App\Util\SearchUtil;
use App\Util\SortUtil;
use Container1MDSyfx\get_Console_Command_ConfigDumpReference_LazyService;
use phpDocumentor\Reflection\Types\Void_;
use Symfony\Component\HttpFoundation\Request;

class ResponseService
{
    private ResponseRepository $responseRepository;
    private PaginationUtil $paginationUtil;
    private SortUtil $sortUtil;
    private SearchUtil $searchUtil;
    private FilterUtil $filterUtil;
    public function __construct(ResponseRepository $responseRepository, PaginationUtil $paginationUtil, SortUtil $sortUtil, SearchUtil $searchUtil, FilterUtil $filterUtil)
    {
        $this->responseRepository = $responseRepository;
        $this->paginationUtil = $paginationUtil;
        $this->sortUtil = $sortUtil;
        $this->searchUtil = $searchUtil;
        $this->filterUtil = $filterUtil;
    }

    public function createResponse(
        ExerciseRun $exerciseRun,
        TestQuestion $testQuestion,
        ?array $answers = [],
        ?string $inputAnswer = null,
        ?string $comment = null
    ): Response{
        $response = new Response();
        $response
            ->setExerciseRun($exerciseRun)
            ->setTestQuestion($testQuestion)
            ->setAnswers($answers)
            ->setInputAnswer($inputAnswer)
            ->setComment($comment)
            ->setUpdatedAt(new \DateTimeImmutable());

        $this->responseRepository->save($response);

        return $response;
    }


    public function updateResponse(Response $response, array $data): Response
    {
        if (isset($data['exerciseRun'])) {
            $response->setExerciseRun($data['exerciseRun']);
        }
        if (isset($data['testQuestion'])) {
            $response->setTestQuestion($data['testQuestion']);
        }
        if (isset($data['score'])) {
            $response->setScore($data['score']);
        }
        if (!empty($data['answers'])) {
            $response->setAnswers($data['answers']);
        }
        if (isset($data['inputAnswer']) && !empty(trim($data['inputAnswer']))) {
            $response->setInputAnswer($data['inputAnswer']);
        }
        if (isset($data['comment']) && !empty(trim($data['comment']))) {
            $response->setComment($data['comment']);
        }

        $response->setUpdatedAt(new \DateTimeImmutable());
        $this->responseRepository->update($response);

        return $response;
    }

    public function deleteResponse(Response $response): void
    {
        $this->responseRepository->delete($response);
    }

    public function getResponseById(int $id): ?Response
    {
        return $this->responseRepository->find($id);
    }

    public function getAllResponses(Request $request): array
    {
        $qb = $this->responseRepository->createResponseQueryBuilder();

        $this->filterUtil->filter($request, $qb,[
            'score',
        ]);

        $this->searchUtil->search($request, $qb, [
            'comment',
        ]);

        $this->sortUtil->sort($request, $qb);

        return $this->paginationUtil->paginate($request, $qb);
    }

    public function getResponseByExerciseRun(ExerciseRun $exerciseRun): array
    {
        return $this->responseRepository->findBy(['exerciseRun' => $exerciseRun]);
    }

    public function getResponsesByTestQuestionForUser(User $user, TestQuestion $testQuestion): array
    {
        return $this->responseRepository->findByTestQuestionForUser($user, $testQuestion);
    }

    public function getResponseByExerciseRunAndTestQuestion(ExerciseRun $exerciseRun, TestQuestion $testQuestion): ?Response
    {
        return $this->responseRepository->findOneBy(['exerciseRun' => $exerciseRun, 'testQuestion' => $testQuestion]);
    }
}
