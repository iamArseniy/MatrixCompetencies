<?php

namespace App\Controller;

use App\Entity\ExerciseRun;
use App\Entity\TestRunNotification;
use App\Enum\ExerciseType;
use App\Enum\Status;
use App\Event\NewExerciseScoreCalculatedEvent;
use App\Service\ExerciseRunService;
use App\Service\ExerciseService;
use App\Service\ResponseService;
use App\Service\SkillService;
use App\Service\TaskResponseService;
use App\Service\TestRunNotificationService;
use App\Service\UserService;
use App\Service\UserSkillScoreService;
use Doctrine\ORM\EntityManagerInterface;
use DomainException;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\EventDispatcher\EventDispatcherInterface;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\CurrentUser;
use Symfony\Component\Security\Http\Attribute\IsGranted;
use Symfony\Component\Serializer\SerializerInterface;

class ExerciseRunController extends AbstractController
{
    #[Route('/api/start-run/exercises/{exerciseId}', requirements: ['exerciseId' => '\d+'], methods: ['POST'])]
    public function startExerciseRun(#[CurrentUser] $user, int $exerciseId, UserService $userService, ExerciseService $exerciseService, ExerciseRunService $exerciseRunService, SerializerInterface $serializer): Response
    {
        if ($user === null) {
            return new JsonResponse(['message' => 'User not found'], Response::HTTP_NOT_FOUND);
        }
        $exercise = $exerciseService->getExerciseById($exerciseId);
        if ($exercise === null) {
            return new JsonResponse(['message' => 'Exercise not found'], Response::HTTP_NOT_FOUND);
        }
        if ($exercise->isPublished() === false) {
            return new JsonResponse(['message' => 'Exercise is not published'], Response::HTTP_NOT_FOUND);
        }
        $incompletedExerciseRun = $exerciseRunService->getIncompletedExerciseRunsByUserAndExercise($user, $exercise);
        if ($incompletedExerciseRun !== null) {
            return new JsonResponse(['message' => 'Exercise run already started'], Response::HTTP_BAD_REQUEST);
        }
        $allExerciseRunsForUserAndExercise = $exerciseRunService->getCompletedExerciseRunsByUserAndExercise($user, $exercise);
        $latestCompletedRunForExercise = array_reduce($allExerciseRunsForUserAndExercise, function (?ExerciseRun $carry, ExerciseRun $item) {
            if (!$carry) {
                return $item;
            }

            return $item->getEndedAt() > $carry->getEndedAt() ? $item : $carry;
        }, null);
        if ($latestCompletedRunForExercise !== null) {
            $threeMonthsLater = $latestCompletedRunForExercise->getEndedAt()->modify('+3 months');
            $now = new \DateTimeImmutable();
            if ($now < $threeMonthsLater) {
                $diff = $now->diff($threeMonthsLater);
                $diffStr = $diff->format('%m months %d days %h hours %i minutes till next run for this exercise');
                return new JsonResponse(['message' => $diffStr], Response::HTTP_BAD_REQUEST);
            }
        }
        $exerciseRun = $exerciseRunService->createExerciseRun($user, $exercise);
        $json = $serializer->serialize($exerciseRun, 'json', ['groups' => ['exerciseRunCreate:read']]);
        return new JsonResponse($json, Response::HTTP_OK, [], true);
    }

    #[Route('/api/users/{userId}/exercise-runs', name:  'completed_exercise_runs_for_user', requirements: ['userId' => '\d+'], methods: ['GET'])]
    public function getExerciseRunsForUser(#[CurrentUser] $currentUser, int $userId, UserService $userService, ExerciseRunService $exerciseRunService, ResponseService $responseService, TaskResponseService $taskResponseService, SerializerInterface $serializer): Response
    {
        if (in_array('ROLE_LEAD', $currentUser->getRoles()) && !$userService->isUserInSameDepartment($currentUser->getId(), $userId)) {
            return new JsonResponse(['message' => 'You are not authorized for this action.'], Response::HTTP_FORBIDDEN);
        }
        $user = $userService->getUserById($userId);
        if ($user === null) {
            return new JsonResponse(['message' => 'User not found'], Response::HTTP_NOT_FOUND);
        }


        $usersExerciseRuns = $exerciseRunService->getAllExerciseRunsByUser($user);
        $json =  json_decode($serializer->serialize($usersExerciseRuns, 'json', ['groups' => ['exerciseRunTitleBig:read']]), true);
        foreach ($json as &$userExerciseRun) {
            $exerciseRun = $exerciseRunService->getExerciseRunById($userExerciseRun['id']);
            if ($exerciseRun->getExercise()->getType() === ExerciseType::TEST) {
                $responses = $responseService->getResponseByExerciseRun($exerciseRun);
                foreach ($responses as $response) {
                    if ($response->getComment() !== null) {
                        $userExerciseRun['commented'] = true;
                        break;
                    }
                }
            } else {
                $taskResponses = $taskResponseService->getResponsesByExerciseRun($exerciseRun);
                foreach ($taskResponses as $taskResponse) {
                    if ($taskResponse->getComment() !== null) {
                        $userExerciseRun['commented'] = true;
                        break;
                    }
                }
            }
        }
        $json = $serializer->serialize($json, 'json', ['groups' => ['exerciseRunTitleBig:read']]);
        return new JsonResponse($json, Response::HTTP_OK, [], true);
    }

    #[Route('/api/users/current-user/exercise-runs', name:  'completed_exercise_runs_for_current_user', methods: ['GET'])]
    public function getCurrentUserExerciseRunsForUser(#[CurrentUser] $user, UserService $userService, ExerciseRunService $exerciseRunService, ResponseService $responseService, TaskResponseService $taskResponseService, SerializerInterface $serializer): Response
    {
        if ($user === null) {
            return new JsonResponse(['message' => 'User not found'], Response::HTTP_NOT_FOUND);
        }
        $usersExerciseRuns = $exerciseRunService->getAllExerciseRunsByUser($user);
        $json =  json_decode($serializer->serialize($usersExerciseRuns, 'json', ['groups' => ['exerciseRunTitleBig:read']]), true);
        foreach ($json as &$userExerciseRun) {
            $exerciseRun = $exerciseRunService->getExerciseRunById($userExerciseRun['id']);
            if ($exerciseRun->getExercise()->getType() === ExerciseType::TEST) {
                $responses = $responseService->getResponseByExerciseRun($exerciseRun);
                foreach ($responses as $response) {
                    if ($response->getComment() !== null) {
                        $userExerciseRun['commented'] = true;
                        break;
                    }
                }
            } else {
                $taskResponses = $taskResponseService->getResponsesByExerciseRun($exerciseRun);
                foreach ($taskResponses as $taskResponse) {
                    if ($taskResponse->getComment() !== null) {
                        $userExerciseRun['commented'] = true;
                        break;
                    }
                }
            }
        }
        $json = $serializer->serialize($json, 'json', ['groups' => ['exerciseRunTitleBig:read']]);
        return new JsonResponse($json, Response::HTTP_OK, [], true);
    }

    #[Route('/api/exercise-runs/{exerciseRunId}', name: 'get_exercise_run_by_id',  requirements: ['exerciseRunId' => '\d+'], methods: ['GET'])]
    public function getExerciseRunById(#[CurrentUser] $currentUser, int $exerciseRunId, ExerciseRunService $exerciseRunService, UserService $userService, SerializerInterface $serializer, ExerciseService $exerciseService): Response
    {
        $exerciseRun = $exerciseRunService->getExerciseRunById($exerciseRunId);
        if ($exerciseRun === null) {
            return new JsonResponse(['message' => 'Exercise run not found'], Response::HTTP_NOT_FOUND);
        }
        if (in_array('ROLE_LEAD', $currentUser->getRoles()) && !$userService->isUserInSameDepartment($currentUser->getId(), $exerciseRun->getEmployee()->getId())) {
            return new JsonResponse(['message' => 'You are not authorized for this action.'], Response::HTTP_FORBIDDEN);
        }

        if ($exerciseRun->getExercise()->getType() === ExerciseType::TEST) {
            $exercise = $exerciseRun->getExercise();
            $exerciseRun = json_decode($serializer->serialize($exerciseRun, 'json', ['groups' => ['exerciseRunTest:read', 'user:read']]), true);
            foreach ($exerciseRun['responses'] as &$response) {
                $answers = $response['answers'];
                unset($response['answers']);
                $inputAnswer = $response['inputAnswer'];
                unset($response['inputAnswer']);
                if ($response['testQuestion']['type'] === 'RADIO' || $response['testQuestion']['type'] === 'CHECKBOX') {
                    foreach ($response['testQuestion']['answerOptions'] as &$answerOption) {
                        if (in_array($answerOption['id'], $answers)) {
                            $answerOption['selected'] = true;
                        }
                    }
                } elseif ($response['testQuestion']['type'] === 'INPUT') {
                    $response['testQuestion']['answerOptions'][0]['inputAnswer'] = $inputAnswer;
                    unset($response['testQuestion']['answerOptions'][0]['text']);
                }
            }
            $data = ['exerciseRun' =>  $exerciseRun, 'exercise' =>  $exercise, 'testQuestions' => $exercise->getTestQuestions()];
            $json = $serializer->serialize($data, 'json', ['groups' => ['exerciseRunTest:read', 'user:read']]);
        } else {
            $exercise = $exerciseRun->getExercise();
            $data = ['exerciseRun' =>  $exerciseRun, 'exercise' =>  $exercise,  'taskQuestion' => $exercise->getTaskQuestions()];
            $json = $serializer->serialize($data, 'json', ['groups' => ['exerciseRunTask:read', 'user:read']]);
        }
        return new JsonResponse($json, Response::HTTP_OK, [], true);
    }

    #[Route('/api/exercise-runs/users/{userId}/exercise/{exerciseId}', name: 'get_exercise_runs_of_exercise_for_user',  requirements: ['userId' => '\d+', 'exerciseId' => '\d+'], methods: ['GET'])]
    #[IsGranted('ROLE_LEAD')]
    public function getExerciseRunsByUserAndExercise(#[CurrentUser] $currentUser, int $userId, int $exerciseId, UserService $userService, ExerciseService $exerciseService, TestRunNotificationService $notificationService, ExerciseRunService $exerciseRunService, SerializerInterface $serializer): Response
    {
        if (in_array('ROLE_LEAD', $currentUser->getRoles()) && !$userService->isUserInSameDepartment($currentUser->getId(), $userId)) {
            return new JsonResponse(['message' => 'You are not authorized for this action.'], Response::HTTP_FORBIDDEN);
        }
        $user = $userService->getUserById($userId);
        if ($user === null) {
            return new JsonResponse(['message' => 'User not found'], Response::HTTP_NOT_FOUND);
        }
        $exercise =  $exerciseService->getExerciseById($exerciseId);
        if ($exercise === null) {
            return new JsonResponse(['message' => 'Exercise not found'], Response::HTTP_NOT_FOUND);
        }
        $exerciseRuns = $exerciseRunService->getAllExerciseRunsByUserAndExercise($user, $exercise);
        $json =  $serializer->serialize($exerciseRuns, 'json', ['groups' => ['exerciseRunTitle:read']]);
        return new JsonResponse($json, Response::HTTP_OK, [], true);
    }

    #[Route('/api/exercise-runs/users/current-user/exercise/{exerciseId}', name: 'get_exercise_runs_of_exercise_for_current_user',  requirements: ['exerciseId' => '\d+'], methods: ['GET'])]
    public function getCurrentUserExerciseRunsByUserAndExercise(#[CurrentUser] $user, int $exerciseId, UserService $userService, ExerciseService $exerciseService, TestRunNotificationService $notificationService, ExerciseRunService $exerciseRunService, SerializerInterface $serializer): Response
    {
        if ($user === null) {
            return new JsonResponse(['message' => 'User not found'], Response::HTTP_NOT_FOUND);
        }
        $exercise =  $exerciseService->getExerciseById($exerciseId);
        if ($exercise === null) {
            return new JsonResponse(['message' => 'Exercise not found'], Response::HTTP_NOT_FOUND);
        }
        $exerciseRuns = $exerciseRunService->getAllExerciseRunsByUserAndExercise($user, $exercise);
        $json =  $serializer->serialize($exerciseRuns, 'json', ['groups' => ['exerciseRunTitle:read']]);
        return new JsonResponse($json, Response::HTTP_OK, [], true);
    }

    #[Route('/api/save/exercise-runs/{exerciseRunId}', name: 'save_exercise_run', requirements: ['exerciseRunId' => '\d+'], methods: ['POST'])]
    public function saveExerciseRunWithoutEnding(#[CurrentUser] $user, int $exerciseRunId, UserService $userService, ExerciseRunService $exerciseRunService, ResponseService $responseService, TaskResponseService $taskResponseService, Request $request, SerializerInterface $serializer): Response
    {
        if ($user === null) {
            return new JsonResponse(['message' => 'User not found'], Response::HTTP_NOT_FOUND);
        }
        $exerciseRun = $exerciseRunService->getExerciseRunById($exerciseRunId);
        if ($exerciseRun === null) {
            return new JsonResponse(['message' => 'Exercise run not found'], Response::HTTP_NOT_FOUND);
        }
        if ($exerciseRun->getStatus() === Status::INREVIEW || $exerciseRun->getStatus() === Status::COMPLETED) {
            return new JsonResponse(['message' => 'Exercise run already ended'], Response::HTTP_NOT_FOUND);
        }
        $data = json_decode($request->getContent(), true);
        if (json_last_error() !== JSON_ERROR_NONE) {
            return new JsonResponse(['message' => 'Invalid JSON'], Response::HTTP_BAD_REQUEST);
        }
        try {
            $exerciseRunService->saveAnswersForExerciseRun($exerciseRun, $data);
        } catch (DomainException $e) {
            return  new JsonResponse(['message' => $e->getMessage()], Response::HTTP_BAD_REQUEST);
        }
        return new JsonResponse(['message' => 'Exercise run saved successfully'], Response::HTTP_OK);
    }

    #[Route('/api/end/exercise-runs/{exerciseRunId}', name: 'end_exercise_run', requirements: ['exerciseRunId' => '\d+'], methods: ['POST'])]
    public function endExerciseRun(#[CurrentUser] $user, int $exerciseRunId, UserService $userService, TestRunNotificationService $notificationService, ExerciseRunService $exerciseRunService, Request $request, UserSkillScoreService $userSkillScoreService, EventDispatcherInterface $eventDispatcher):  Response
    {
        if ($user === null) {
            return new JsonResponse(['message' => 'User not found'], Response::HTTP_NOT_FOUND);
        }
        $exerciseRun = $exerciseRunService->getExerciseRunById($exerciseRunId);
        if ($exerciseRun === null) {
            return new JsonResponse(['message' => 'Exercise run not found'], Response::HTTP_NOT_FOUND);
        }
        if ($exerciseRun->getStatus() === Status::INREVIEW || $exerciseRun->getStatus() === Status::COMPLETED) {
            return new JsonResponse(['message' => 'Exercise run already ended'], Response::HTTP_NOT_FOUND);
        }

        $data = json_decode($request->getContent(), true);
        if (json_last_error() !== JSON_ERROR_NONE) {
            return new JsonResponse(['message' => 'Invalid JSON'], Response::HTTP_BAD_REQUEST);
        }
        try {
            $exerciseRunService->saveAnswersForExerciseRun($exerciseRun, $data);
        } catch (DomainException $e) {
            return  new JsonResponse(['message' => $e->getMessage()], Response::HTTP_BAD_REQUEST);
        }
        $exercise = $exerciseRun->getExercise();
        if ($exercise->getType() === ExerciseType::TEST) {
            $exerciseRunService->calculateExerciseRunScore($exerciseRun);
            $userSkillScore = $userSkillScoreService->getOneByUserAndSkill($user, $exerciseRun->getExercise()->getSkill());
            if  ($userSkillScore === null) {
                $userSkillScore = $userSkillScoreService->createUserSkillScore($user, $exerciseRun->getExercise()->getSkill());
            }
            $exerciseRunService->updateExerciseRun($exerciseRun, ['status' => Status::COMPLETED, 'ended' => 1]);
            $notificationService->createTestRunNotification($user, $exerciseRun);
            $event = new NewExerciseScoreCalculatedEvent($exerciseRun, $userSkillScore);
            $eventDispatcher->dispatch($event, $event::NAME);
        } else {
            $exerciseRunService->updateExerciseRun($exerciseRun, ['status' => Status::INREVIEW, 'ended' => 1]);
        };
        return new JsonResponse(['message' => 'Exercise run ended successfully'], Response::HTTP_OK);
    }

    #[Route('/api/users/{userId}/evaluate/exercise-runs/{exerciseRunId}', name: 'evaluate_exercise_run', requirements: ['userId' => '\d+', 'exerciseRunId' => '\d+'], methods: ['POST'])]
    #[IsGranted('ROLE_LEAD')]
    public function taskEvaluation(#[CurrentUser] $currentUser, int $userId, int $exerciseRunId, UserService $userService, TestRunNotificationService $notificationService, ExerciseRunService $exerciseRunService, Request $request, EventDispatcherInterface $eventDispatcher, TaskResponseService $taskResponseService, UserSkillScoreService $userSkillScoreService): Response
    {
        if (in_array('ROLE_LEAD', $currentUser->getRoles()) && !$userService->isUserInSameDepartment($currentUser->getId(), $userId)) {
            return new JsonResponse(['message' => 'You are not authorized for this action.'], Response::HTTP_FORBIDDEN);
        }
        $user = $userService->getUserById($userId);
        if ($user === null) {
            return new JsonResponse(['message' => 'User not found'], Response::HTTP_NOT_FOUND);
        }
        $exerciseRun = $exerciseRunService->getExerciseRunById($exerciseRunId);
        if ($exerciseRun === null) {
            return new JsonResponse(['message' => 'Exercise run not found'], Response::HTTP_NOT_FOUND);
        } elseif ($exerciseRun->getExercise()->getType() === ExerciseType::TEST) {
            return new JsonResponse(['message' => 'Test exercise can\'t be evaluated'], Response::HTTP_BAD_REQUEST);
        } elseif ($exerciseRun->getStatus() === Status::INCOMPLETED) {
            return new JsonResponse(['message' => 'Exercise run is not completed'], Response::HTTP_BAD_REQUEST);
        } elseif ($exerciseRun->getStatus() === Status::COMPLETED) {
            return new JsonResponse(['message' => 'Exercise run is already evaluated'], Response::HTTP_BAD_REQUEST);
        }

        $data = json_decode($request->getContent(), true);
        if (json_last_error() !== JSON_ERROR_NONE) {
            return new JsonResponse(['message' => 'Invalid JSON'], Response::HTTP_BAD_REQUEST);
        }
        $exercise = $exerciseRun->getExercise();
        $exerciseTaskQuestions = $exercise->getTaskQuestions();
        $taskQuestion = null;
        foreach ($exerciseTaskQuestions as $exerciseTaskQuestion) {
            $taskQuestion = $exerciseTaskQuestion;
            break;
        }
        $taskResponse = $taskResponseService->getTaskResponseByExerciseRunAndTaskQuestion($exerciseRun, $taskQuestion);
        $taskResponseService->updateTaskResponse($taskResponse, $data);
        $exerciseRunService->calculateExerciseRunScore($exerciseRun);
        $userSkillScore = $userSkillScoreService->getOneByUserAndSkill($user, $exerciseRun->getExercise()->getSkill());
        if  ($userSkillScore === null) {
            $userSkillScore = $userSkillScoreService->createUserSkillScore($user, $exerciseRun->getExercise()->getSkill());
        }
        $exerciseRunService->updateExerciseRun($exerciseRun, ['status' => Status::COMPLETED]);
        $notificationService->createTestRunNotification($user, $exerciseRun);
        $event = new NewExerciseScoreCalculatedEvent($exerciseRun, $userSkillScore);
        $eventDispatcher->dispatch($event, $event::NAME);
        return new JsonResponse(['message' => 'Exercise run evaluated successfully'], Response::HTTP_OK);
    }

    #[Route('/api/users/{userId}/exercise/{exerciseId}/title-page', name: 'skill_title_page', requirements: ['userId' => '\d+', 'exerciseId' => '\d+'], methods: ['GET'])]
    public function getExerciseTitle(#[CurrentUser] $currentUser, int $userId, int $exerciseId, UserService $userService, ExerciseService $exerciseService, ExerciseRunService $exerciseRunService, SerializerInterface $serializer): Response
    {
        if (in_array('ROLE_LEAD', $currentUser->getRoles()) && !$userService->isUserInSameDepartment($currentUser->getId(), $userId)) {
            return new JsonResponse(['message' => 'You are not authorized for this action.'], Response::HTTP_FORBIDDEN);
        }
        $exercise =  $exerciseService->getExerciseById($exerciseId);
        if ($exercise === null) {
            return new JsonResponse(['message' => 'Exercise not found'], Response::HTTP_NOT_FOUND);
        }
        $user = $userService->getUserById($userId);
        if ($user === null) {
            return new JsonResponse(['message' => 'User not found'], Response::HTTP_NOT_FOUND);
        }
        $exercises = $exerciseService->getOneExerciseWithStatusByUser($userId, true, $exerciseId);
        $exerciseRunsForUserAndExercise = $exerciseRunService->getAllExerciseRunsByUserAndExercise($user, $exercise);
        $latestRunForExercise = array_reduce($exerciseRunsForUserAndExercise, function (?ExerciseRun $carry, ExerciseRun $item) {
            if (!$carry) {
                return $item;
            }

            return $item->getStartedAt() > $carry->getStartedAt() ? $item : $carry;
        }, null);
        $data = ['exercise' => $exercises, 'latestRun' => $latestRunForExercise, 'exerciseRuns' => $exerciseRunsForUserAndExercise];
        $json = $serializer->serialize($data, 'json', ['groups' => ['exerciseRunTitle:read']]);
        return new JsonResponse($json, Response::HTTP_OK, [], true);
    }

    #[Route('/api/users/current-user/exercise/{exerciseId}/title-page', name: 'skill_title_page_current_user', requirements: ['exerciseId' => '\d+'], methods: ['GET'])]
    public function getCurrentUserExerciseTitle(#[CurrentUser] $user, int $exerciseId, UserService $userService, ExerciseService $exerciseService, ExerciseRunService $exerciseRunService, SerializerInterface $serializer): Response
    {
        $exercise =  $exerciseService->getExerciseById($exerciseId);
        if ($exercise === null) {
            return new JsonResponse(['message' => 'Exercise not found'], Response::HTTP_NOT_FOUND);
        }
        if ($user === null) {
            return new JsonResponse(['message' => 'User not found'], Response::HTTP_NOT_FOUND);
        }
        $exercises = $exerciseService->getOneExerciseWithStatusByUser($user->getId(), true, $exerciseId);
        $exerciseRunsForUserAndExercise = $exerciseRunService->getAllExerciseRunsByUserAndExercise($user, $exercise);
        $latestRunForExercise = array_reduce($exerciseRunsForUserAndExercise, function (?ExerciseRun $carry, ExerciseRun $item) {
            if (!$carry) {
                return $item;
            }

            return $item->getStartedAt() > $carry->getStartedAt() ? $item : $carry;
        }, null);
        $data = ['exercise' => $exercises, 'latestRun' => $latestRunForExercise, 'exerciseRuns' => $exerciseRunsForUserAndExercise];
        $json = $serializer->serialize($data, 'json', ['groups' => ['exerciseRunTitle:read']]);
        return new JsonResponse($json, Response::HTTP_OK, [], true);
    }

    #[Route('/api/test-responses/{testResponseId}/set-comment', name: 'set_comment', requirements: ['testResponseId' => '\d+'], methods: ['PUT'])]
    public function setCommentForTestResponse(int $testResponseId, ResponseService $responseService, Request $request): Response
    {
        $testResponse = $responseService->getResponseById($testResponseId);
        if ($testResponse === null) {
            return new JsonResponse(['message' => 'Test response not found'], Response::HTTP_NOT_FOUND);
        }

        $data = json_decode($request->getContent(), true);
        if (json_last_error() !== JSON_ERROR_NONE) {
            return new JsonResponse(['message' => 'Invalid JSON'], Response::HTTP_BAD_REQUEST);
        }

        if (!isset($data['comment']) || empty(trim($data['comment']))) {
            return new JsonResponse(['message' => 'Comment field in right format is required'], Response::HTTP_BAD_REQUEST);
        }

        $responseService->updateResponse($testResponse, ['comment' => $data['comment']]);
        return new JsonResponse(['message' => 'Comment for response successfully added'], Response::HTTP_OK);
    }
}
