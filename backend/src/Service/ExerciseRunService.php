<?php

namespace App\Service;

use App\Entity\Exercise;
use App\Entity\ExerciseRun;
use App\Entity\User;
use App\Enum\ExerciseType;
use App\Enum\Status;
use App\Enum\TestQuestionType;
use App\Repository\ExerciseRunRepository;
use App\Util\FilterUtil;
use App\Util\PaginationUtil;
use App\Util\SortUtil;
use DomainException;
use Symfony\Component\HttpFoundation\Request;

class ExerciseRunService
{
    private ExerciseRunRepository $exerciseRunRepository;
    private ResponseService $responseService;
    private TaskResponseService $taskResponseService;
    private AnswerOptionService $answerOptionService;
    private ExerciseTestQuestionService $exerciseTestQuestionService;
    private TestQuestionService $testQuestionService;
    private TaskQuestionService $taskQuestionService;
    private ExerciseService $exerciseService;
    private UserService $userService;

    public function __construct(ExerciseRunRepository $exerciseRunRepository, UserService $userService, ExerciseService $exerciseService, ResponseService $responseService, TaskResponseService $taskResponseService, AnswerOptionService $answerOptionService, ExerciseTestQuestionService $exerciseTestQuestionService, TestQuestionService $testQuestionService, TaskQuestionService $taskQuestionService)
    {
        $this->exerciseRunRepository = $exerciseRunRepository;
        $this->responseService = $responseService;
        $this->taskResponseService = $taskResponseService;
        $this->answerOptionService = $answerOptionService;
        $this->testQuestionService = $testQuestionService;
        $this->exerciseTestQuestionService = $exerciseTestQuestionService;
        $this->taskQuestionService = $taskQuestionService;
        $this->exerciseService = $exerciseService;
        $this->userService = $userService;
    }

    public function createExerciseRun(User $user, Exercise $exercise): ExerciseRun
    {
        $exerciseRun = new ExerciseRun();
        $exerciseRun->setStartedAt(new \DateTimeImmutable());
        $exerciseRun->setStatus(Status::INCOMPLETED);
        $exerciseRun->setExercise($exercise);
        $exerciseRun->setEmployee($user);
        $this->exerciseRunRepository->save($exerciseRun);
        return $exerciseRun;
    }

    public function updateExerciseRun(ExerciseRun $exerciseRun, array $data): ExerciseRun
    {
        $updateExerciseRun = $this->exerciseRunRepository->find($exerciseRun->getId());
        if (isset($data['status'])) {
            $updateExerciseRun->setStatus($data['status']);
        }
        if (isset($data['ended'])) {
            $updateExerciseRun->setEndedAt(new \DateTimeImmutable());
        }

        $this->exerciseRunRepository->update();
        return $updateExerciseRun;
    }

    public function saveAnswersForExerciseRun(ExerciseRun $exerciseRun, array $data): void
    {
        $exercise = $exerciseRun->getExercise();
        if ($exercise->getType() === ExerciseType::TEST) {
            if (isset($data['answers'])) {
                $myData = $data['answers'];
            } else {
                throw new DomainException('Answers is required');
            }
            foreach ($myData as $responseData) {
                if (!isset($responseData['test_question_id'])) {
                    throw new DomainException('test_question_id field is required for this type of question');
                }
                $testQuestionId = $responseData['test_question_id'];
                $testQuestion = $this->testQuestionService->getTestQuestionById($testQuestionId);
                $exerciseTestQuestion = $this->exerciseTestQuestionService->getExerciseTestQuestionByExerciseAndTestQuestion($exercise, $testQuestion);
                if ($exerciseTestQuestion === null) {
                    throw new DomainException('Test question with this id does not belong to this exercise');
                }
                if ($testQuestion !== null && ($testQuestion->getType() === TestQuestionType::CHECKBOX || $testQuestion->getType() === TestQuestionType::RADIO_BUTTON)) {
                    if (!isset($responseData['answers']) || empty($responseData['answers'])) {
                        throw new DomainException('answers field is required for this type of question');
                    }
                    $response = $this->responseService->getResponseByExerciseRunAndTestQuestion($exerciseRun, $testQuestion);
                    if ($response === null) {
                        $this->responseService->createResponse(exerciseRun: $exerciseRun, testQuestion: $testQuestion, answers: $responseData['answers']);
                    } else {
                        $data = ['answers' => $responseData['answers']];
                        $this->responseService->updateResponse($response, $data);
                    }
                } elseif ($testQuestion !== null) {
                    if (!isset($responseData['input_answer']) || empty(trim($responseData['input_answer']))) {
                        throw new DomainException('input_answer is required for this type of question');
                    }
                    $response = $this->responseService->getResponseByExerciseRunAndTestQuestion($exerciseRun, $testQuestion);
                    if ($response === null) {
                        $this->responseService->createResponse(exerciseRun: $exerciseRun, testQuestion: $testQuestion, inputAnswer: $responseData['input_answer']);
                    } else {
                        $data = ['inputAnswer' => $responseData['input_answer']];
                        $this->responseService->updateResponse($response, $data);
                    }
                }
            }
        } else {
            if (isset($data['answers'])) {
                $myData = $data['answers'];
            } else {
                throw new DomainException('Answers is required');
            }
            foreach ($myData as $taskResponseData) {
                if (!isset($taskResponseData['task_question_id'])) {
                    throw new DomainException('task_question_id field is required for this type of question');
                }
                $taskQuestionId = $taskResponseData['task_question_id'];
                $taskQuestion = $this->taskQuestionService->getTaskQuestionByExerciseAndId($exercise, $taskQuestionId);
                if ($taskQuestion === null) {
                    throw new DomainException('Task question with this id does not belong to this task');
                }
                $taskResponse = $this->taskResponseService->getTaskResponseByExerciseRunAndTaskQuestion($exerciseRun, $taskQuestion);
                if (!isset($taskResponseData['user_answer']) || empty(trim($taskResponseData['user_answer']))) {
                    throw new DomainException('user_answer is required for this type of question');
                }
                if ($taskResponse === null) {
                    $this->taskResponseService->createTaskResponse($exerciseRun, $taskQuestion, userAnswer: $taskResponseData['user_answer']);
                } else {
                    $data = ['userAnswer' => $taskResponseData['user_answer']];
                    $this->taskResponseService->updateTaskResponse($taskResponse, $data);
                }
            }
        }
    }

    public function calculateExerciseRunScore(ExerciseRun $exerciseRun): void
    {
        $updateExerciseRun = $this->exerciseRunRepository->find($exerciseRun->getId());
        $exercise = $exerciseRun->getExercise();
        $score = 0;
        if ($exercise->getType() == ExerciseType::TASK) {
            $responses = $exerciseRun->getTaskResponses();
            foreach ($responses as $response) {
                $score = $response->getScore();
            }
        } else {
            $responses = $exerciseRun->getResponses();

            foreach ($responses as $response) {
                $testQuestion = $response->getTestQuestion();
                $correctAnswerOptions = $this->answerOptionService->getAllCorrectAnswerOptionsByTestQuestion($testQuestion);
                $rightOptionsCount = $testQuestion->getCountRights();
                if ($testQuestion->getType() === TestQuestionType::CHECKBOX || $testQuestion->getType() === TestQuestionType::RADIO_BUTTON) {
                    $correctAnswerOptionIds = [];
                    foreach ($correctAnswerOptions as $correctAnswerOption) {
                        $correctAnswerOptionIds[] = $correctAnswerOption->getId();
                    }
                    $responseOptionsIds = $response->getAnswers();
                    $commonCount = count(array_intersect(array_unique($responseOptionsIds), array_unique($correctAnswerOptionIds)));
                    if ($rightOptionsCount !== null) {
                        $ratio = $commonCount / $rightOptionsCount;
                        if ($ratio != 1 || (count($responseOptionsIds) !== count($correctAnswerOptionIds))) {
                            $ratio = 0;
                        }
                        $data = ['score' => $ratio];
                        $this->responseService->updateResponse($response, $data);
                    } else {
                        $ratio = 0;
                        $data = ['score' => $ratio];
                        $this->responseService->updateResponse($response, $data);
                    }
                } else {
                    $inputAnswer = trim($response->getInputAnswer());
                    $correctInput = trim($correctAnswerOptions[0]->getText());
                    $commonCount = ($inputAnswer == $correctInput) ? 1 : 0;
                    if ($rightOptionsCount !== null) {
                        $ratio = $commonCount / $rightOptionsCount;
                        $data = ['score' => $ratio];
                        $this->responseService->updateResponse($response, $data);
                    } else {
                        $ratio = 0;
                        $data = ['score' => $ratio];
                        $this->responseService->updateResponse($response, $data);
                    }
                }
                $score += $ratio;
            }
        }

        $updateExerciseRun->setScore($score);
        $updateExerciseRun->setResultScore(round($score / $exercise->getMaxScore() * 10, 1));
        $this->exerciseRunRepository->update();
    }

    public function getCompletedExerciseRunsByUser(User $user): array
    {
        return $this->exerciseRunRepository->findBy(['employee' => $user, 'status' => [Status::COMPLETED, Status::INREVIEW]]);
    }

    public function getAllExerciseRunsByUser(User $user): array
    {
        return $this->exerciseRunRepository->findBy(['employee' => $user]);

    }

    public function getExerciseRunById(int $exerciseRunId): ?ExerciseRun
    {
        return $this->exerciseRunRepository->find($exerciseRunId);
    }

    public function getCompletedExerciseRunsByUserAndExercise(User $user, Exercise $exercise): array
    {
        return $this->exerciseRunRepository->findBy(['employee' => $user, 'exercise' => $exercise, 'status' => Status::COMPLETED]);
    }

    public function getIncompletedExerciseRunsByUserAndExercise(User $user, Exercise $exercise): ?ExerciseRun
    {
        return $this->exerciseRunRepository->findOneBy(['employee' => $user, 'exercise' => $exercise, 'status' => Status::INCOMPLETED]);
    }

    public function getAllInReviewExerciseRuns(): array
    {
        return $this->exerciseRunRepository->findBy(['status' => Status::INREVIEW]);
    }

    public function getAllExerciseRunsByUserAndExercise(User $user, Exercise $exercise): array
    {
        return $this->exerciseRunRepository->findBy(['employee' => $user, 'exercise' => $exercise]);
    }

    public function getUserTestResultsBySkillId(int $userId, int $skillId): array
    {
        $testResults = [];
        $exercises = $this->exerciseService->getExercisesBySkillId($skillId);
        $user = $this->userService->getUserById($userId);
        if ($user === null) {
            throw new DomainException('User does not exist');
        }
        foreach ($exercises as $exercise) {
            $allExerciseRunsForUserAndExercise = $this->getCompletedExerciseRunsByUserAndExercise($user, $exercise);

            $latestCompletedRunForExercise = array_reduce($allExerciseRunsForUserAndExercise, function (?ExerciseRun $carry, ExerciseRun $item) {
                if (!$carry) {
                    return $item;
                }

                return $item->getEndedAt() > $carry->getEndedAt() ? $item : $carry;
            }, null);
            if ($latestCompletedRunForExercise!==null) {
                $testResults[$exercise->getName()] = ["id" => $exercise->getId(), "user_score" => $latestCompletedRunForExercise->getScore()];
            } else {
                $testResults[$exercise->getName()] = ["id" => $exercise->getId(), "user_score" => "-"];
            }
        }
        return $testResults;
    }

    public function getAllInReviewExerciseRunsPaginated(
        Request $request,
        PaginationUtil $paginationUtil,
        FilterUtil $filterUtil,
        SortUtil $sortUtil
    ): array
    {
        $qb = $this->exerciseRunRepository->findInReviewExerciseRuns();

        $filterUtil->filter($request, $qb, [
            'e.type'
        ]);

        $sortUtil->sort($request, $qb);

        return $paginationUtil->paginate($request, $qb);
    }
}
