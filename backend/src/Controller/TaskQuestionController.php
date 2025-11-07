<?php

namespace App\Controller;

use App\Service\CompetencyGroupService;
use App\Service\ExerciseService;
use App\Service\TaskQuestionService;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\CurrentUser;
use Symfony\Component\Security\Http\Attribute\IsGranted;
use Symfony\Component\Serializer\SerializerInterface;

class TaskQuestionController extends AbstractController
{
    #[Route('/api/taskQuestions', name:'get_all_taskQuestion', methods:['GET'])]
    #[IsGranted('ROLE_LEAD')]
    public function getAllTaskQuestion(Request $request, TaskQuestionService $taskQuestionService, SerializerInterface $serializer): Response
    {
        $taskQuestion = $taskQuestionService->getAllActiveTaskQuestion($request);
        $json = $serializer->serialize($taskQuestion, 'json', [
            'groups' => ['taskQuestion:read']
        ]);

        return new JsonResponse($json,Response::HTTP_OK, [], true);
    }

    #[Route('/api/taskQuestions/{taskQuestionId}', name: 'get_taskQuestion_by_id', requirements: ['taskQuestionId' => '\d+'], methods: ['GET'])]
    public function getTaskQuestionById(int $taskQuestionId, TaskQuestionService $taskQuestionService, SerializerInterface $serializer): Response
    {
        $taskQuestion = $taskQuestionService->getTaskQuestionById($taskQuestionId);
        if ($taskQuestion===null) {
            return new JsonResponse(['message' => 'TaskQuestions not found'], Response::HTTP_NOT_FOUND);
        }
        $json = $serializer->serialize($taskQuestion, 'json', ['groups'=>['taskQuestion:read']]);
        return new JsonResponse($json, Response::HTTP_OK, [], true);
    }

    #[Route('/api/taskQuestions/create', name: 'create_taskQuestion', methods: ['POST'])]
    #[IsGranted('ROLE_LEAD')]
    public function createTaskQuestion(
        Request                 $request,
        TaskQuestionService     $taskQuestionService,
        ExerciseService         $exerciseService,
        SerializerInterface     $serializer,
        CompetencyGroupService $competencyGroupService,
        #[CurrentUser] $currentUser
    ): Response {
        $data = json_decode($request->getContent(), true);
        if (json_last_error() !== JSON_ERROR_NONE) {
            return new JsonResponse(['message' => 'Invalid JSON'], Response::HTTP_BAD_REQUEST);
        }
        if (!isset($data['exerciseId']) || empty(trim($data['exerciseId']))) {
            return new JsonResponse(['message' => 'Exercise ID is required'], Response::HTTP_BAD_REQUEST);
        }
        if (!isset($data['name']) || empty(trim($data['name']))) {
            return new JsonResponse(['message' => 'Task question name is required'], Response::HTTP_BAD_REQUEST);
        }
        if (!isset($data['text']) || empty(trim($data['text']))) {
            return new JsonResponse(['message' => 'Task question text is required'], Response::HTTP_BAD_REQUEST);
        }

        $exercise = $exerciseService->getExerciseById((int)$data['exerciseId']);
        if (!$exercise) {
            return new JsonResponse(['message' => 'Exercise not found'], Response::HTTP_NOT_FOUND);
        }
        $competencyGroupId = $exercise->getSkill()->getCompetency()->getCompetencyGroup()->getId();

        if (in_array('ROLE_LEAD', $currentUser->getRoles()) && !$competencyGroupService->isCompetencyGroupInHisDepartment($competencyGroupId, $currentUser)) {
            return $this->json(['message' => 'You are not authorized for this action.'], Response::HTTP_FORBIDDEN);
        }

        try {
            $question = $taskQuestionService->createTaskQuestion(
                $exercise,
                trim($data['name']),
                trim($data['text']),
                trim($data['hint']) ?? null,
                $data['image'] ?? null
            );
        }catch (\DomainException $e){
            return new JsonResponse(['message' => $e->getMessage()], Response::HTTP_BAD_REQUEST);
        } catch (\Exception $exception) {
            return new JsonResponse(['message' => $exception->getMessage()], Response::HTTP_BAD_REQUEST);
        }

        $json = $serializer->serialize($question, 'json', ['groups' => ['taskQuestion:read']]);
        return new JsonResponse($json, Response::HTTP_CREATED, [], true);
    }

    #[Route('/api/taskQuestions/update/{taskQuestionsId}', name: 'update_taskQuestion', requirements: ['taskQuestionsId' => '\d+'], methods: ['PUT'])]
    #[IsGranted('ROLE_LEAD')]
    public function updateTaskQuestion(
        #[CurrentUser]          $currentUser,
        int                     $taskQuestionsId,
        Request                 $request,
        TaskQuestionService     $taskQuestionService,
        CompetencyGroupService  $competencyGroupService,
        SerializerInterface     $serializer
    ): Response {
        $question = $taskQuestionService->getTaskQuestionById($taskQuestionsId);
        if ($question === null) {
            return new JsonResponse(['message' => 'TaskQuestion not found'], Response::HTTP_NOT_FOUND);
        }

        $data = json_decode($request->getContent(), true)?: [];
        if (json_last_error() !== JSON_ERROR_NONE) {
            return new JsonResponse(['message' => 'Invalid JSON'], Response::HTTP_BAD_REQUEST);
        }
        if (!array_key_exists('name', $data) && !array_key_exists('hint', $data)) {
            return new JsonResponse(
                ['message' => 'Provide at least one of: name, hint'],
                Response::HTTP_BAD_REQUEST
            );
        }

        $name = array_key_exists('name', $data) ? $data['name'] : null;
        $hint = array_key_exists('hint', $data) ? $data['hint'] : null;

        $competencyGroupId = $question->getExercise()->getSkill()->getCompetency()->getCompetencyGroup()->getId();

        if (in_array('ROLE_LEAD', $currentUser->getRoles()) && !$competencyGroupService->isCompetencyGroupInHisDepartment($competencyGroupId, $currentUser)) {
            return $this->json(['message' => 'You are not authorized for this action.'], Response::HTTP_FORBIDDEN);
        }

        try {
            $updated = $taskQuestionService->updateTaskQuestion($question, $name, $hint);
        }catch (\DomainException $e){
            return new JsonResponse(['message' => $e->getMessage()], Response::HTTP_BAD_REQUEST);
        }

        $json = $serializer->serialize(
            $updated,
            'json',
            ['groups' => ['taskQuestion:read']]
        );

        return new JsonResponse($json, Response::HTTP_OK, [], true);
    }

    #[Route('/api/taskQuestions/delete/{taskQuestionsId}', name: 'delete_taskQuestion', requirements: ['taskQuestionsId' => '\d+'], methods: ['DELETE'])]
    #[IsGranted('ROLE_LEAD')]
    public function deleteTaskQuestion(
        #[CurrentUser]          $currentUser,
        int                     $taskQuestionsId,
        CompetencyGroupService  $competencyGroupService,
        TaskQuestionService     $taskQuestionService
    ): Response {
        $question = $taskQuestionService->getTaskQuestionById($taskQuestionsId);
        if ($question === null) {
            throw new NotFoundHttpException('TaskQuestion not found');
        }

        $competencyGroupId = $question->getExercise()->getSkill()->getCompetency()->getCompetencyGroup()->getId();

        if (in_array('ROLE_LEAD', $currentUser->getRoles()) && !$competencyGroupService->isCompetencyGroupInHisDepartment($competencyGroupId, $currentUser)) {
            return $this->json(['message' => 'You are not authorized for this action.'], Response::HTTP_FORBIDDEN);
        }

        $taskQuestionService->makeInactive($question);

        return new JsonResponse(['message' => 'TaskQuestion deactivated'], Response::HTTP_OK);
    }
}
