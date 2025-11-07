<?php

namespace App\Controller;

use App\Entity\UserTag;
use App\Enum\RoleType;
use App\Service\CompetencyGroupService;
use App\Service\CompetencyService;
use App\Service\DepartmentService;
use App\Service\ExerciseRunService;
use App\Service\SkillService;
use App\Service\TagService;
use App\Service\UserCompetencyScoreService;
use App\Service\UserSkillScoreService;
use App\Service\UserTagService;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use App\Service\UserService;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\CurrentUser;
use Symfony\Component\Security\Http\Attribute\IsGranted;
use Symfony\Component\Serializer\SerializerInterface;

class UserController extends AbstractController
{
    #[Route('/api/users', name: 'get_all_users', methods: ['GET'])]
    #[IsGranted('ROLE_LEAD')]
    public function getAllUsers(#[CurrentUser] $currentUser, Request $request, UserService $userService, SerializerInterface $serializer): Response
    {
        try {
            $users = $userService->getAllActiveUsers($request);
            if (empty($users['items'])) {
                return new JsonResponse([], Response::HTTP_OK);
            }

            if (in_array('ROLE_LEAD', $currentUser->getRoles())) {
                $filteredUsers = $userService->getUsersInSameDepartment($currentUser->getId(), $request);
            } else {
                $filteredUsers = $users;
            }

            if (empty($filteredUsers['items'])) {
                return new JsonResponse([], Response::HTTP_OK);
            }

            $json = $serializer->serialize($filteredUsers, 'json', ['groups' => ['user:read', 'departmentForUser:read']]);
            return new JsonResponse($json, Response::HTTP_OK, [], true);
        } catch (\DomainException $e) {
            return $this->json(['message' => $e->getMessage()], Response::HTTP_NOT_FOUND);
        }
    }

    #[Route('/api/users-no-department', name: 'get_users_no_department', methods: ['GET'])]
    #[IsGranted('ROLE_LEAD')]
    public function getUsersWithoutDepartment(UserService $userService, SerializerInterface $serializer): Response
    {
        $users = $userService->getUsersWithoutDepartment();
        $json = $serializer->serialize($users, 'json', ['groups' => ['user:read', 'departmentForUser:read']]);
        return new JsonResponse($json, Response::HTTP_OK, [], true);
    }

    #[Route('/api/users/{userId}', name: 'get_user_by_id', requirements: ['userId' => '\d+'], methods: ['GET'])]
    #[IsGranted('ROLE_LEAD')]
    public function getUserById(#[CurrentUser] $currentUser, int $userId, UserService $userService, SerializerInterface $serializer): Response
    {
        try {
            if (in_array('ROLE_LEAD', $currentUser->getRoles()) && !$userService->isUserInSameDepartment($currentUser->getId(), $userId)) {
                return $this->json(['message' => 'You are not authorized for this action.'], Response::HTTP_FORBIDDEN);
            }

            $user = $userService->getUserById($userId);
            if ($user === null) {
                return new JsonResponse(['message' => 'No users found'], Response::HTTP_NOT_FOUND);
            }

            $json = $serializer->serialize($user, 'json', ['groups' => ['user:read', 'departmentForUser:read']]);
            return new JsonResponse($json, Response::HTTP_OK, [], true);
        } catch (\Exception $e) {
            return $this->json(['message' => $e->getMessage()], Response::HTTP_BAD_REQUEST);
        }
    }

    #[Route('/api/current-user', name: 'get_current_user', methods: ['GET'])]
    public function getCurrentUser(#[CurrentUser] $user, SerializerInterface $serializer): Response
    {
        if ($user === null) {
            return new JsonResponse(['message' => 'No users found'], Response::HTTP_NOT_FOUND);
        }
        $json = $serializer->serialize($user, 'json', ['groups' => ['user:read', 'departmentForUser:read']]);
        return new JsonResponse($json, Response::HTTP_OK, [], true);
    }

    #[Route('api/users/{userId}/tags', name: 'get_user_tags', requirements: ['userId' => '\d+'], methods: ['GET'])]
    #[IsGranted('ROLE_LEAD')]
    public function getUserTags(#[CurrentUser] $currentUser, int $userId, SerializerInterface $serializer, TagService $tagService, UserService $userService): Response
    {
        try {
            if (in_array('ROLE_LEAD', $currentUser->getRoles()) && !$userService->isUserInSameDepartment($currentUser->getId(), $userId)) {
                return $this->json(['message' => 'You are not authorized for this action.'], Response::HTTP_FORBIDDEN);
            }
            $tags = $tagService->findTagsByUserId($userId);
            if (empty($tags)) {
                return new JsonResponse([], Response::HTTP_OK);
            }
            $json = $serializer->serialize($tags, 'json', ['groups' => ['tag:read']]);
            return new JsonResponse($json, Response::HTTP_OK, [], true);
        } catch (\DomainException $e) {
            return $this->json(['message' => $e->getMessage()], Response::HTTP_BAD_REQUEST);
        }
    }

    #[Route('api/users/{userId}/competency-groups', name: 'get_user_competency_groups', requirements: ['userId' => '\d+'], methods: ['GET'])]
    public function getUserCompetencyGroups(
        #[CurrentUser] $currentUser,
        int $userId,
        CompetencyGroupService $competencyGroupService,
        UserService $userService,
        UserCompetencyScoreService $userCompetencyScoreService,
        SerializerInterface $serializer
    ): Response {
        try {
            if (in_array('ROLE_LEAD', $currentUser->getRoles()) && !$userService->isUserInSameDepartment($currentUser->getId(), $userId)) {
                return new JsonResponse(['message' => 'You are not authorized for this action.'], Response::HTTP_FORBIDDEN);
            }

            $user = $userService->getUserById($userId);
            if ($user === null) {
                return new JsonResponse(['message' => 'User not found'], Response::HTTP_NOT_FOUND);
            }

            $competencyGroups = $competencyGroupService->getUsersCompetencyGroups($user);

            $data = [];
            foreach ($competencyGroups as $group) {
                $competencies = [];
                foreach ($group->getCompetencies() as $competency) {
                    $scoreEntity = $userCompetencyScoreService->getUserCompetencyScoreByUserAndCompetency($user, $competency);

                    $scoreData = $scoreEntity ? [
                        'score' => $scoreEntity->getScore(),
                        'leadMarkAverage' => $scoreEntity->getLeadMarkAverage(),
                    ] : null;

                    $competencies[] = [
                        'id' => $competency->getId(),
                        'name' => $competency->getName(),
                        'userCompetencyScores' => $scoreData ? [$scoreData] : [],
                    ];
                }

                $data[] = [
                    'id' => $group->getId(),
                    'name' => $group->getName(),
                    'competencies' => $competencies,
                ];
            }

            return new JsonResponse($data, Response::HTTP_OK);

        } catch (\DomainException $exception) {
            return new JsonResponse(['message' => $exception->getMessage()], Response::HTTP_BAD_REQUEST);
        }
    }

    #[Route('api/users/{userId}/tags/add/{tagId}', name: 'add_user_tag', requirements: ['userId' => '\d+', 'tagId' => '\d+'], methods: ['POST'])]
    #[IsGranted('ROLE_LEAD')]
    public function addUserTag(#[CurrentUser] $currentUser, int $userId, int $tagId, UserTagService $userTagService, UserService $userService): Response
    {
        try {
            if (in_array('ROLE_LEAD', $currentUser->getRoles()) && !$userService->isUserInSameDepartment($currentUser->getId(), $userId)) {
                return $this->json(['message' => 'You are not authorized for this action.'], Response::HTTP_FORBIDDEN);
            }
            $message = $userTagService->addUserTag($userId, $tagId);
            return $this->json(['message' => $message], Response::HTTP_CREATED);
        } catch (\DomainException $e) {
            return $this->json(['message' => $e->getMessage()], Response::HTTP_NOT_FOUND);
        }
    }

    #[Route('api/users/skill-scores/competency/{competencyId}', name: 'get_user_skill_scores_by_competency_id', requirements: ['competencyId' => '\d+'], methods: ['GET'])]
    public function getCurrentUserSkillScoresByCompetencyId(#[CurrentUser] $user, int $competencyId, ExerciseRunService $exerciseRunService, CompetencyService $competencyService, SkillService $skillService, UserSkillScoreService $userSkillScoreService, SerializerInterface $serializer): Response
    {
        $competency = $competencyService->getCompetencyById($competencyId);
        if ($user === null) {
            return new JsonResponse(['message' => 'User not found'], Response::HTTP_NOT_FOUND);
        }
        if ($competency === null) {
            return new JsonResponse(['message' => 'Competency not found'], Response::HTTP_NOT_FOUND);
        }
        $userSkillScores = $skillService->getSkillScoreByUserAndCompetency($user, $competency);
        $json = json_decode($serializer->serialize($userSkillScores, 'json', ['groups' => ['skillScoresForUser:read']]), true);
        foreach ($json as &$skillScore) {
            $userSkillScore = $userSkillScoreService->getOneByUserAndSkill($user, $skillService->getSkillById($skillScore['skill']['id']));
            if ($userSkillScore !== null) {
                $skillScore['skill']['dynamics'] = $userSkillScore->isDynamics();
                $skillScore['skill']['manual_dynamics'] = $userSkillScore->isManualDynamics();
            } else {
                $skillScore['skill']['dynamics'] = null;
                $skillScore['skill']['manual_dynamics'] = null;
            }
            $skillScore['results'] = $exerciseRunService->getUserTestResultsBySkillId($user->getId(), $skillScore['skill']['id']);
        }
        $json = $serializer->serialize($json, 'json', ['groups' => ['skillScoresForUser:read']]);
        return new JsonResponse($json, Response::HTTP_OK, [], true);
    }

    #[Route('api/users/{userId}/skill-scores/competency/{competencyId}', name: 'get_admin_user_skill_scores_by_competency_id', requirements: ['userId' => '\d+', 'competencyId' => '\d+'], methods: ['GET'])]
    #[IsGranted('ROLE_LEAD')]
    public function getUserSkillScoresByCompetencyId(#[CurrentUser] $currentUser, int $userId, int $competencyId, UserService $userService, CompetencyService $competencyService, SkillService $skillService, ExerciseRunService $exerciseRunService, UserSkillScoreService $userSkillScoreService, SerializerInterface $serializer): Response
    {
        try {
            if (in_array('ROLE_LEAD', $currentUser->getRoles()) && !$userService->isUserInSameDepartment($currentUser->getId(), $userId)) {
                return new JsonResponse(['message' => 'You are not authorized for this action.'], Response::HTTP_FORBIDDEN);
            }

            $competency = $competencyService->getCompetencyById($competencyId);
            $user = $userService->getUserById($userId);

            if ($user === null) {
                return new JsonResponse(['message' => 'User not found'], Response::HTTP_NOT_FOUND);
            }
            if ($competency === null) {
                return new JsonResponse(['message' => 'Competency not found'], Response::HTTP_NOT_FOUND);
            }

            $userSkillScores = $skillService->getSkillScoreByUserAndCompetency($user, $competency);
            $json = json_decode($serializer->serialize($userSkillScores, 'json', ['groups' => ['skillScoresForUser:read']]), true);

            foreach ($json as &$skillScore) {
                $userSkillScore = $userSkillScoreService->getOneByUserAndSkill($user, $skillService->getSkillById($skillScore['skill']['id']));
                if ($userSkillScore !== null) {
                    $skillScore['skill']['dynamics'] = $userSkillScore->isDynamics();
                    $skillScore['skill']['manual_dynamics'] = $userSkillScore->isManualDynamics();
                } else {
                    $skillScore['skill']['dynamics'] = null;
                    $skillScore['skill']['manual_dynamics'] = null;
                }
                $skillScore['results'] = $exerciseRunService->getUserTestResultsBySkillId($user->getId(), $skillScore['skill']['id']);
            }

            $json = $serializer->serialize($json, 'json', ['groups' => ['skillScoresForUser:read']]);
            return new JsonResponse($json, Response::HTTP_OK, [], true);

        } catch (\DomainException $exception) {
            return new JsonResponse(['message' => $exception->getMessage()], Response::HTTP_BAD_REQUEST);
        }
    }

    #[Route('api/users/{userId}/test-results/skills/{skillId}', name: 'get_user_test_results_by_skill_id', requirements: ['userId' => '\d+', 'skillId' => '\d+'], methods: ['GET'])]
    #[IsGranted('ROLE_LEAD')]
    public function getUserTestResultsBySkillId(#[CurrentUser] $currentUser, int $userId, int $skillId, ExerciseRunService $exerciseRunService, SerializerInterface $serializer, UserService $userService): Response
    {
        try {
            if (in_array('ROLE_LEAD', $currentUser->getRoles()) && !$userService->isUserInSameDepartment($currentUser->getId(), $userId)) {
                return $this->json(['message' => 'You are not authorized for this action.'], Response::HTTP_FORBIDDEN);
            }

            $results = $exerciseRunService->getUserTestResultsBySkillId($userId, $skillId);

            if (empty($results)) {
                return new JsonResponse([], Response::HTTP_OK);
            }

            $json = $serializer->serialize($results, 'json');
            return new JsonResponse($json, Response::HTTP_OK, [], true);

        } catch (\DomainException $exception) {
            return new JsonResponse(['message' => $exception->getMessage()], Response::HTTP_BAD_REQUEST);
        }
    }

    #[Route('api/users/current/test-results/skills/{skillId}', name: 'get_current_user_test_results_by_skill_id', requirements: ['skillId' => '\d+'], methods: ['GET'])]
    public function getCurrentUserTestResultsBySkillId(int $skillId, ExerciseRunService $exerciseRunService, SerializerInterface $serializer, #[CurrentUser] $currentUser): Response
    {
        try {
            $results = $exerciseRunService->getUserTestResultsBySkillId($currentUser->getId(), $skillId);
        } catch (\DomainException $exception) {
            return new JsonResponse(['message' => $exception->getMessage()], Response::HTTP_BAD_REQUEST);
        }

        $json = $serializer->serialize($results, 'json');
        return new JsonResponse($json, Response::HTTP_OK, [], true);
    }

    #[Route('api/users/{userId}/tags/remove/{tagId}', name: 'remove_user_tag', requirements: ['userId' => '\d+', 'tagId' => '\d+'], methods: ['DELETE'])]
    #[IsGranted('ROLE_LEAD')]
    public function removeUserTag(#[CurrentUser] $currentUser, int $userId, int $tagId, UserService $userService, TagService $tagService, UserTagService $userTagService): Response
    {
        try {
            if (in_array('ROLE_LEAD', $currentUser->getRoles()) && !$userService->isUserInSameDepartment($currentUser->getId(), $userId)) {
                return new JsonResponse(['message' => 'You are not authorized for this action.'], Response::HTTP_FORBIDDEN);
            }

            $tag = $tagService->getTagById($tagId);

            $userTagService->makeInactiveUserTag($userId, $tagId);
            return new JsonResponse(['message' => 'User tag set to inactive'], Response::HTTP_OK);
        }catch (\DomainException $exception) {
            return new JsonResponse(['message' => $exception->getMessage()], Response::HTTP_BAD_REQUEST);
        }
    }


    #[Route('api/users/delete/{userId}', name: 'delete_user', requirements: ['userId' => '\d+'], methods: ['DELETE'])]
    #[IsGranted('ROLE_ADMIN')]
    public function deleteUser(int $userId, UserService $userService, SerializerInterface $serializer): Response
    {
        $user = $userService->getUserById($userId);
        if ($user === null) {
            return new JsonResponse(['message' => 'User not found'], Response::HTTP_NOT_FOUND);
        }
        $userService->makeInactive($user);
        return new JsonResponse(['message' => 'User deactivated'], Response::HTTP_OK, []);
    }

    #[Route('/api/users/update/{userId}', name: 'update_user', requirements: ['userId' => '\d+'], methods: ['PUT'])]
    #[IsGranted('ROLE_LEAD')]
    public function updateUser(#[CurrentUser] $currentUser, int $userId, UserService $userService, DepartmentService $departmentService, Request $request, SerializerInterface $serializer): Response
    {
        $user = $userService->getUserById($userId);

        if ($user === null) {
            return new JsonResponse(['message' => 'User not found'], Response::HTTP_NOT_FOUND);
        }
        try {

            if (in_array('ROLE_LEAD', $currentUser->getRoles()) && !$userService->isUserInSameDepartment($currentUser->getId(), $userId)) {
                return new JsonResponse(['message' => 'You are not authorized for this action.'], Response::HTTP_FORBIDDEN);
            }

            $data = json_decode($request->getContent(), true);
            if (json_last_error() !== JSON_ERROR_NONE) {
                return new JsonResponse(['message' => 'Invalid JSON: ' . json_last_error_msg()], Response::HTTP_BAD_REQUEST);
            }

            if (isset($data['role']) && !empty(trim($data['role']))) {
                $type = trim($data['role']);
                if (!in_array($type, [RoleType::ADMIN->value, RoleType::LEAD->value, RoleType::EMPLOYEE->value], true)) {
                    return new JsonResponse(['message' => 'Right user role is required'], Response::HTTP_BAD_REQUEST);
                }
            }

            if (isset($data['department_id']) && !empty(trim($data['department_id']))) {
                $departmentId = (int)$data['department_id'];
                $department = $departmentService->getDepartmentById($departmentId);
                if ($department === null) {
                    return new JsonResponse(['message' => 'Department not found'], Response::HTTP_NOT_FOUND);
                } else {
                    $data['department'] = $department;
                }
            }

            $updated = $userService->updateUser($user, $data);

            $json = $serializer->serialize($updated, 'json', ['groups' => ['tag:read']]);
            return new JsonResponse($json, Response::HTTP_OK, [], true);
        } catch (\DomainException $e) {
            return new JsonResponse(['message' => $e->getMessage()], Response::HTTP_NOT_FOUND);
        }
    }

    #[Route('/api/users/update-role/{userId}', name: 'update_role', requirements: ['userId' => '\d+'], methods: ['PUT'])]
    #[IsGranted('ROLE_ADMIN')]
    public function updateRole(int $userId, UserService $userService, Request $request, SerializerInterface $serializer): Response
    {

        $data = json_decode($request->getContent(), true);
        if (json_last_error() !== JSON_ERROR_NONE) {
            return new JsonResponse(['message' => 'Invalid JSON'], Response::HTTP_BAD_REQUEST);
        }

        if (!isset($data['role']) || empty(trim(($data['role'])))) {
            return new JsonResponse(['message' => 'User role is required'], Response::HTTP_BAD_REQUEST);
        }
        $type = trim($data['role']);
        if (!in_array($type, [RoleType::ADMIN->value, RoleType::LEAD->value, RoleType::EMPLOYEE->value], true)) {
            return new JsonResponse(["message" => "Right user role is required"], Response::HTTP_BAD_REQUEST);
        }
        $userService->updateRole($user, $type);
        return new JsonResponse(['message' => "User role updated: $type"], Response::HTTP_OK, []);
    }

    #[Route('/api/users/create', name: 'create_user', methods: ['POST'])]
    #[IsGranted('ROLE_ADMIN')]
    public function createUser(Request $request, UserService $userService): Response
    {
        $data = json_decode($request->getContent(), true);
        if (json_last_error() !== JSON_ERROR_NONE) {
            return new JsonResponse(['message' => 'Invalid JSON'], Response::HTTP_BAD_REQUEST);
        }
        if (!isset($data['email']) || empty(trim(($data['email'])))) {
            return new JsonResponse(['message' => 'Email is necessary'], Response::HTTP_BAD_REQUEST);
        }
        if (!filter_var($data['email'], FILTER_VALIDATE_EMAIL)) {
            return new JsonResponse(['message' => 'Wrong email format'], Response::HTTP_BAD_REQUEST);
        }
        if (!isset($data['firstName']) || empty(trim(($data['firstName'])))) {
            return new JsonResponse(['message' => 'User name is required'], Response::HTTP_BAD_REQUEST);
        }
        if (!isset($data['lastName']) || empty(trim(($data['lastName'])))) {
            return new JsonResponse(['message' => 'User last name is required'], Response::HTTP_BAD_REQUEST);
        }
        if (!isset($data['password']) || empty(trim(($data['password'])))) {
            return new JsonResponse(['message' => 'User password is required'], Response::HTTP_BAD_REQUEST);
        }
        if (!isset($data['role']) || empty(trim(($data['role'])))) {
            return new JsonResponse(['message' => 'User role is required'], Response::HTTP_BAD_REQUEST);
        }
        $type = trim($data['role']);
        if (!in_array($type, [RoleType::ADMIN->value, RoleType::LEAD->value, RoleType::EMPLOYEE->value], true)) {
            return new JsonResponse(["message" => "Right user role is required"], Response::HTTP_BAD_REQUEST);
        }

        try {
            $user = $userService->createUser(
                $data['email'],
                $data['password'],
                $data['firstName'],
                $data['lastName'],
                $data['patronymic'] ?? null,
                $data['role'],
                $data['position'] ?? null,
                $data['department_id'] ?? null

            );
        } catch (\DomainException $e) {
            return new JsonResponse(['message' => $e->getMessage()], Response::HTTP_CONFLICT);
        }
        return new JsonResponse(['id' => $user->getId(), 'name' => $user->getFirstName(), 'email' => $user->getEmail(), 'password' => $data['password']], Response::HTTP_CREATED);

    }

    #[Route('/api/users/create-password', name: 'create_password', methods: ['GET'])]
    #[IsGranted('ROLE_ADMIN')]
    public function createPassword(UserService $userService): Response
    {
        $password = $userService->createPassword();
        return new JsonResponse(['message' => 'Password created', 'password' => $password], Response::HTTP_CREATED);

    }

    #[Route('/api/users/update-password', name: 'update_password', methods: ['POST'])]
    public function updatePassword(#[CurrentUser] $user, Request $request, UserService $userService): Response
    {
        $data = json_decode($request->getContent(), true);
        if (json_last_error() !== JSON_ERROR_NONE) {
            return new JsonResponse(['message' => 'Invalid JSON'], Response::HTTP_BAD_REQUEST);
        }
        if (!isset($data['password']) || empty(trim(($data['password'])))) {
            return new JsonResponse(['message' => 'User name is required'], Response::HTTP_BAD_REQUEST);
        }
        try {
            $userService->updatePassword($user, trim($data['password']));
        } catch (\DomainException $e) {
            return new JsonResponse(['message' => $e->getMessage()], Response::HTTP_CONFLICT);
        }
        return new JsonResponse(['message' => 'Password updated'], Response::HTTP_CREATED);

    }

    #[Route('/api/upload/avatar', name: 'user_upload_avatar', methods: ['POST'])]
    public function uploadAvatar(
        #[CurrentUser]      $user,
        Request             $request,
        UserService         $userService,
        SerializerInterface $serializer
    ): Response
    {
        $file = $request->files->get('image');
        if (!$file) {
            return new JsonResponse(['message' => 'No file uploads'], Response::HTTP_BAD_REQUEST);
        }

        try {
            $user = $userService->uploadAvatar($user, $file);
        } catch (\Exception $e) {
            return new JsonResponse(['message' => $e->getMessage()], Response::HTTP_BAD_REQUEST);
        }

        $json = $serializer->serialize(['message' => 'Avatar uploaded', 'imagePath' => $user->getImage()], 'json');
        return new JsonResponse($json, Response::HTTP_CREATED, [], true);
    }

    #[Route('/api/detach/avatar', name: 'user_detach_avatar', requirements: ['userId' => '\d+'], methods: ['DELETE'])]
    public function detachAvatar(
        #[CurrentUser]      $user,
        UserService         $userService,
        SerializerInterface $serializer
    ): Response
    {

        try {
            $user = $userService->detachAvatar($user);
        } catch (\Exception $e) {
            return new JsonResponse(['message' => $e->getMessage()], Response::HTTP_BAD_REQUEST);
        }

        $json = $serializer->serialize(['message' => 'Avatar detached successfully'], 'json');
        return new JsonResponse($json, Response::HTTP_OK, [], true);
    }

    #[Route('/api/users/department/{departmentId}', name: 'get_users_by_department_id', requirements: ['departmentId' => '\d+'], methods: ['GET'])]
    #[IsGranted('ROLE_LEAD')]
    public function getUsersByDepartmentId(#[CurrentUser] $currentUser, Request $request, int $departmentId, UserService $userService, DepartmentService $departmentService, SerializerInterface $serializer): Response
    {
        $department = $departmentService->getDepartmentById($departmentId);
        if ($department === null) {
            return new JsonResponse(['message' => 'Department not found'], Response::HTTP_NOT_FOUND);
        }

        $currentUserDepartment = $currentUser->getDepartment();

        if ($currentUserDepartment === null || $currentUserDepartment->getId() !== $departmentId) {
            return new JsonResponse(['message' => 'You are not authorized for this action.'], Response::HTTP_FORBIDDEN);
        }

        $users = $userService->getUsersByDepartmentId($departmentId, $request);

        $json = $serializer->serialize($users, 'json', ['groups' => ['user:read', 'departmentForUser:read']]);

        return new JsonResponse($json, Response::HTTP_OK, [], true);
    }
}
