<?php

namespace App\Controller;

use App\Command\CreateExerciseCommand;
use App\Command\CreateNewVersionExerciseCommand;
use App\Entity\Exercise;
use App\Enum\ExerciseType;
use App\Service\ExerciseService;
use App\Service\SkillService;
use App\Service\UserService;
use App\UseCase\CreateExerciseUseCase;
use App\UseCase\CreateNewVersionExerciseUseCase;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\CurrentUser;
use Symfony\Component\Security\Http\Attribute\IsGranted;
use Symfony\Component\Serializer\SerializerInterface;

class ExerciseController extends AbstractController
{
    #[Route('/api/exercises', name: 'get_all_exercises', methods: ['GET'])]
    public function getAllExercises(#[CurrentUser] $currentUser, SkillService $skillService, Request $request, ExerciseService $exerciseService, SerializerInterface $serializer): Response
    {
        if (in_array('ROLE_LEAD', $currentUser->getRoles()) || in_array('ROLE_EMPLOYEE', $currentUser->getRoles())) {
            $currentUserDepartment = $currentUser->getDepartment();
            if ($currentUserDepartment === null) {
                return new JsonResponse(['message' => 'You must have department to continue'], Response::HTTP_BAD_REQUEST);
            }
            $skills = $skillService->getSkillsByDepartment($currentUserDepartment, $request)['items'];
            $exercises = $exerciseService->getActiveExerciseBySkillsQueryBuilder($skills, $request);
        } else {
            $exercises = $exerciseService->getAllActiveExercises($request);
        }
        $json = $serializer->serialize($exercises, 'json', ['groups' => ['exercise:read']]);
        return new JsonResponse($json, Response::HTTP_OK, [], true);
    }

    #[Route('/api/exercises-for-user', name: 'get_all_exercises_no_pagination', methods: ['GET'])]
    public function getAllExercisesWithoutPagination(ExerciseService $exerciseService, SerializerInterface $serializer): Response
    {
        $exercises = $exerciseService->getAllActiveExercisesWithoutPagination();
        $json = $serializer->serialize($exercises, 'json', ['groups' => ['exercise:read']]);
        return new JsonResponse($json, Response::HTTP_OK, [], true);
    }

    #[Route('/api/exercises/{exerciseId}', name: 'get_exercise_by_id', requirements: ['exerciseId' => '\d+'], methods: ['GET'])]
    public function getExerciseById(int $exerciseId, ExerciseService $exerciseService, SerializerInterface $serializer): Response
    {
        $exercise = $exerciseService->getExerciseById($exerciseId);
        if ($exercise === null) {
            return new JsonResponse(['message' => 'Exercise not found'], Response::HTTP_NOT_FOUND);
        }
        $json = $serializer->serialize($exercise, 'json', ['groups' => ['exercise:read']]);
        return new JsonResponse($json, Response::HTTP_OK, [], true);
    }

    #[Route('/api/exercises/active/{exerciseId}', name: 'get_active_exercise_by_id', requirements: ['exerciseId' => '\d+'], methods: ['GET'])]
    public function getActiveExerciseById(int $exerciseId, ExerciseService $exerciseService, SerializerInterface $serializer): Response
    {
        $exercise = $exerciseService->getActiveExerciseById($exerciseId);
        if ($exercise === null) {
            return new JsonResponse(['message' => 'Exercise not found'], Response::HTTP_NOT_FOUND);
        }
        $json = $serializer->serialize($exercise, 'json', ['groups' => ['exercise:read']]);
        return new JsonResponse($json, Response::HTTP_OK, [], true);
    }

    #[Route('/api/exercises/create', name: 'create_exercise', methods: ['POST'])]
    #[IsGranted('ROLE_LEAD')]
    public function createExercise(#[CurrentUser] $currentUser, SkillService $skillService, Request $request, CreateExerciseUseCase $createExerciseUseCase, SerializerInterface $serializer): Response
    {
        $data = json_decode($request->getContent(), true);
        if (json_last_error() !== JSON_ERROR_NONE) {
            return new JsonResponse(['message' => 'Invalid JSON: ' . json_last_error_msg()], Response::HTTP_BAD_REQUEST);
        }
        if (!isset($data['name']) || empty(trim(($data['name'])))) {
            return new JsonResponse(['message' => 'Exercise name is required'], Response::HTTP_BAD_REQUEST);
        }
        if (!isset($data['type']) || empty(trim($data['type'])) || (trim($data['type']) != ExerciseType::TEST->value && trim($data['type']) != ExerciseType::TASK->value)) {
            return new JsonResponse(["message" => "Right exercise type is required"], Response::HTTP_BAD_REQUEST);
        }
        if (!isset($data['published']) || !(is_bool($data['published']))) {
            return new JsonResponse(["message" => "boolean published-field is required"], Response::HTTP_BAD_REQUEST);
        }
        if (!isset($data['skill_id']) || empty(trim(($data['skill_id'])))) {
            return new JsonResponse(['message' => 'Skill_id is required'], Response::HTTP_BAD_REQUEST);
        }
        $skill = $skillService->getSkillById($data['skill_id']);
        if ($skill == null) {
            return new JsonResponse(['message' => 'Skill not found'], Response::HTTP_NOT_FOUND);
        }
        if (in_array('ROLE_LEAD', $currentUser->getRoles())) {
            $currentUserDepartment = $currentUser->getDepartment();
            if ($currentUserDepartment === null) {
                return new JsonResponse(['message' => 'You must have department to continue'], Response::HTTP_BAD_REQUEST);
            }
            $skills = $skillService->getSkillsByDepartment($currentUserDepartment, $request)['items'];

            if (!in_array($skill, $skills)) {
                return new JsonResponse(['message' => 'You are not authorized for this action.'], Response::HTTP_NOT_FOUND);
            }
        }
        try {
            $command = new CreateExerciseCommand(
                name: $data['name'],
                description: $data['description'] ?? null,
                type: $data['type'],
                published: $data['published'],
                skillId: $data['skill_id'],
                creatorUserId: $currentUser->getId(),
                questions: $data['questions'] ?? []
            );
            $exercise = $createExerciseUseCase->execute($command);
        } catch (\InvalidArgumentException|\Exception $e) {
            return new JsonResponse(['message' => $e->getMessage()], Response::HTTP_BAD_REQUEST);
        }
        $json = $serializer->serialize($exercise, 'json', ['groups' => ['exercise:read']]);
        return new JsonResponse($json, Response::HTTP_CREATED, [], true);
    }

    #[Route('/api/exercises/createNewVersion', name: 'create_new_version_exercise', methods: ['POST'])]
    #[IsGranted('ROLE_LEAD')]
    public function createNewVersionExercise(#[CurrentUser] $currentUser, SkillService $skillService, Request $request, CreateNewVersionExerciseUseCase $createNewVersionExerciseUseCase, ExerciseService $exerciseService, SerializerInterface $serializer): Response
    {
        $data = json_decode($request->getContent(), true);
        if (json_last_error() !== JSON_ERROR_NONE) {
            return new JsonResponse(['message' => 'Invalid JSON: ' . json_last_error_msg()], Response::HTTP_BAD_REQUEST);
        }
        if (!isset($data['name']) || empty(trim(($data['name'])))) {
            return new JsonResponse(['message' => 'Exercise name is required'], Response::HTTP_BAD_REQUEST);
        }
        if (!isset($data['type']) || empty(trim($data['type'])) || (trim($data['type']) != ExerciseType::TEST->value && trim($data['type']) != ExerciseType::TASK->value)) {
            return new JsonResponse(["message" => "Right exercise type is required"], Response::HTTP_BAD_REQUEST);
        }
        if (!isset($data['published']) || !(is_bool($data['published']))) {
            return new JsonResponse(["message" => "boolean published-field is required"], Response::HTTP_BAD_REQUEST);
        }
        if (!isset($data['previous_version_exercise_id']) || empty(trim(($data['previous_version_exercise_id'])))) {
            return new JsonResponse(['message' => 'previous_version_exercise_id is required'], Response::HTTP_BAD_REQUEST);
        }

        $exercisePrevVersion = $exerciseService->getExerciseById($data['previous_version_exercise_id']);
        if ($exercisePrevVersion == null) {
            return new JsonResponse(['message' => "Previous Version Exercise not found"], Response::HTTP_NOT_FOUND);
        }
        $skill = $exercisePrevVersion->getSkill();
        if ($skill == null) {
            return new JsonResponse(['message' => 'Skill not found'], Response::HTTP_NOT_FOUND);
        }
        if (in_array('ROLE_LEAD', $currentUser->getRoles())) {
            $currentUserDepartment = $currentUser->getDepartment();
            if ($currentUserDepartment === null) {
                return new JsonResponse(['message' => 'You must have department to continue'], Response::HTTP_BAD_REQUEST);
            }
            $skills = $skillService->getSkillsByDepartment($currentUserDepartment, $request)['items'];

            if (!in_array($skill, $skills)) {
                return new JsonResponse(['message' => 'You are not authorized for this action.'], Response::HTTP_NOT_FOUND);
            }
        }
        try {
            $command = new CreateNewVersionExerciseCommand(
                name: $data['name'],
                description: $data['description'] ?? null,
                type: $data['type'],
                published: $data['published'],
                creatorUserId: $currentUser->getId(),
                previousVersionExerciseId: $data['previous_version_exercise_id'],
                questions: $data['questions'] ?? []
            );

            $exercise = $createNewVersionExerciseUseCase->execute($command);
        } catch (\InvalidArgumentException|\Exception $e) {
            return new JsonResponse(['message' => $e->getMessage()], Response::HTTP_BAD_REQUEST);
        }
        $json = $serializer->serialize($exercise, 'json', ['groups' => ['exercise:read']]);
        return new JsonResponse($json, Response::HTTP_CREATED, [], true);
    }


    #[Route('/api/exercises/update/{exerciseId}', name: 'update_exercise', requirements: ['exerciseId' => '\d+'], methods: ['PUT'])]
    #[IsGranted('ROLE_LEAD')]
    public function updateExercise(#[CurrentUser] $currentUser, SkillService $skillService, int $exerciseId, Request $request, ExerciseService $exerciseService, SerializerInterface $serializer): Response
    {
        $exercise = $exerciseService->getExerciseById($exerciseId);
        if ($exercise === null) {
            return new JsonResponse(['message' => 'Exercise not found'], Response::HTTP_NOT_FOUND);
        }

        $skill = $exercise->getSkill();
        if ($skill == null) {
            return new JsonResponse(['message' => 'Skill not found'], Response::HTTP_NOT_FOUND);
        }
        if (in_array('ROLE_LEAD', $currentUser->getRoles())) {
            $currentUserDepartment = $currentUser->getDepartment();
            if ($currentUserDepartment === null) {
                return new JsonResponse(['message' => 'You must have department to continue'], Response::HTTP_BAD_REQUEST);
            }
            $skills = $skillService->getSkillsByDepartment($currentUserDepartment, $request)['items'];

            if (!in_array($skill, $skills)) {
                return new JsonResponse(['message' => 'You are not authorized for this action.'], Response::HTTP_NOT_FOUND);
            }
        }
        try {
            $data = json_decode($request->getContent(), true);
            if (json_last_error() !== JSON_ERROR_NONE) {
                return new JsonResponse(['message' => 'Invalid JSON'], Response::HTTP_BAD_REQUEST);
            }
            $exercise = $exerciseService->updateExercise($exercise, $data);
        } catch (\Exception $e) {
            return new JsonResponse(["message" => $e->getMessage()], Response::HTTP_BAD_REQUEST);
        }
        $json = $serializer->serialize($exercise, 'json', ['groups' => ['exercise:read']]);
        return new JsonResponse($json, Response::HTTP_OK, [], true);
    }

    #[Route('/api/exercises/skills/{skillId}', name: 'get_exercises_by_skill_id', requirements: ['skillId' => '\d+'], methods: ['GET'])]
    public function getExercisesBySkillId(int $skillId, ExerciseService $exerciseService, SerializerInterface $serializer): Response
    {
        try {
            $exercises = $exerciseService->getExercisesBySkillId($skillId);
        } catch (\DomainException $e) {
            return new JsonResponse(['message' => $e->getMessage()], Response::HTTP_BAD_REQUEST);
        }
        $json = $serializer->serialize($exercises, 'json', ['groups' => ['exerciseBySkill:read']]);
        return new JsonResponse($json, Response::HTTP_OK, [], true);
    }

    #[Route('/api/exercises/users/{userId}/skills/{skillId}', name: 'get_exercises_with_status_by_user_and_skill_id', requirements: ['userId' => '\d+', 'skillId' => '\d+'], methods: ['GET'])]
    public function getExercisesWithStatusByUserAndSkillId(#[CurrentUser] $currentUser, SkillService $skillService, int $userId, Request $request, int $skillId, UserService $userService, ExerciseService $exerciseService, SerializerInterface $serializer): Response
    {
        $skill = $skillService->getSkillById($skillId);
        $user = $userService->getUserById($userId);
        if ($skill == null) {
            return new JsonResponse(['message' => 'Skill not found'], Response::HTTP_NOT_FOUND);
        }
        if ($user === null) {
            return new JsonResponse(['message' => 'User not found'], Response::HTTP_NOT_FOUND);
        }
        if (in_array('ROLE_LEAD', $currentUser->getRoles()) && (!$userService->isUserInSameDepartment($currentUser->getId(), $userId))) {
            return new JsonResponse(['message' => 'You are not authorized for this action.'], Response::HTTP_FORBIDDEN);
        }

        $exercises = $exerciseService->getExercisesWithStatusByUserAndSkillId($userId, $skillId, true);
        $json = $serializer->serialize($exercises, 'json');
        return new JsonResponse($json, Response::HTTP_OK, [], true);
    }

    #[Route('/api/exercises/users/current-user/skills/{skillId}', name: 'get_exercises_with_status_by_user_and_skill_id_current_user', requirements: ['skillId' => '\d+'], methods: ['GET'])]
    public function getCurrentUserExercisesWithStatusByUserAndSkillId(#[CurrentUser] $user, int $skillId, SkillService $skillService, ExerciseService $exerciseService, SerializerInterface $serializer): Response
    {
        $skill = $skillService->getSkillById($skillId);
        if ($skill === null) {
            return new JsonResponse(['message' => 'Skill not found'], Response::HTTP_NOT_FOUND);
        }
        if ($user === null) {
            return new JsonResponse(['message' => 'User not found'], Response::HTTP_NOT_FOUND);
        }
        $exercises = $exerciseService->getExercisesWithStatusByUserAndSkillId($user->getId(), $skillId, true);
        $json = $serializer->serialize($exercises, 'json');
        return new JsonResponse($json, Response::HTTP_OK, [], true);
    }

    #[Route('/api/exercises/archived/users/{userId}/skills/{skillId}', name: 'get_archived_exercises_with_status_by_user_and_skill_id', requirements: ['userId' => '\d+', 'skillId' => '\d+'], methods: ['GET'])]
    #[IsGranted('ROLE_LEAD')]
    public function getArchivedExercisesWithStatusByUserAndSkillId(#[CurrentUser] $currentUser, int $userId, int $skillId, UserService $userService, SkillService $skillService, ExerciseService $exerciseService, SerializerInterface $serializer): Response
    {
        $skill = $skillService->getSkillById($skillId);
        $user = $userService->getUserById($userId);
        if ($skill === null) {
            return new JsonResponse(['message' => 'Skill not found'], Response::HTTP_NOT_FOUND);
        }
        if ($user === null) {
            return new JsonResponse(['message' => 'User not found'], Response::HTTP_NOT_FOUND);
        }
        if (in_array('ROLE_LEAD', $currentUser->getRoles()) && (!$userService->isUserInSameDepartment($currentUser->getId(), $userId))) {
            return new JsonResponse(['message' => 'You are not authorized for this action.'], Response::HTTP_FORBIDDEN);
        }
        $exercises = $exerciseService->getExercisesWithStatusByUserAndSkillId($userId, $skillId, false);
        $json = $serializer->serialize($exercises, 'json');
        return new JsonResponse($json, Response::HTTP_OK, [], true);
    }

    #[Route('/api/exercises/archived/users/current-user/skills/{skillId}', name: 'get_archived_exercises_with_status_by_user_and_skill_id_current_user', requirements: ['skillId' => '\d+'], methods: ['GET'])]
    public function getCurrentUserArchivedExercisesWithStatusByUserAndSkillId(#[CurrentUser] $user, int $skillId, SkillService $skillService, ExerciseService $exerciseService, SerializerInterface $serializer): Response
    {
        $skill = $skillService->getSkillById($skillId);
        if ($skill === null) {
            return new JsonResponse(['message' => 'Skill not found'], Response::HTTP_NOT_FOUND);
        }
        if ($user === null) {
            return new JsonResponse(['message' => 'User not found'], Response::HTTP_NOT_FOUND);
        }
        $exercises = $exerciseService->getExercisesWithStatusByUserAndSkillId($user->getId(), $skillId, false);
        $json = $serializer->serialize($exercises, 'json');
        return new JsonResponse($json, Response::HTTP_OK, [], true);
    }

    #[Route('/api/exercises/delete/{exerciseId}', name: 'delete_exercise', requirements: ['exerciseId' => '\d+'], methods: ['DELETE'])]
    #[IsGranted('ROLE_LEAD')]
    public function deleteExercise(#[CurrentUser] $currentUser,SkillService $skillService, int $exerciseId, Request $request, ExerciseService $exerciseService, SerializerInterface $serializer): Response
    {
        $exercise = $exerciseService->getExerciseById($exerciseId);
        if ($exercise === null) {
            return new JsonResponse(['message' => 'Exercise not found'], Response::HTTP_NOT_FOUND);
        }

        $skill = $exercise->getSkill();
        if ($skill == null) {
            return new JsonResponse(['message' => 'Skill not found'], Response::HTTP_NOT_FOUND);
        }
        if (in_array('ROLE_LEAD', $currentUser->getRoles())) {
            $currentUserDepartment = $currentUser->getDepartment();
            if ($currentUserDepartment === null) {
                return new JsonResponse(['message' => 'You must have department to continue'], Response::HTTP_BAD_REQUEST);
            }
            $skills = $skillService->getSkillsByDepartment($currentUserDepartment, $request)['items'];

            if (!in_array($skill, $skills)) {
                return new JsonResponse(['message' => 'You are not authorized for this action.'], Response::HTTP_NOT_FOUND);
            }
        }

        $exerciseService->makeInactive($exercise);
        return new JsonResponse(["message" => "Exercise successfully deleted"], Response::HTTP_OK);
    }


}
