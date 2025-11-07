<?php

namespace App\Controller;

use App\Entity\Department;
use App\Entity\DepartmentCompetencyGroup;
use App\Repository\DepartmentRepository;
use App\Service\CompetencyGroupService;
use App\Service\DepartmentCompetencyGroupService;
use App\Service\DepartmentService;
use App\Service\UserService;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\CurrentUser;
use Symfony\Component\Security\Http\Attribute\IsGranted;
use Symfony\Component\Serializer\SerializerInterface;

class DepartmentController extends AbstractController
{
    #[Route('/api/departments', name: 'departments', methods: ['GET'])]
    #[IsGranted('ROLE_ADMIN')]
    public function getAllDepartments(Request $request, DepartmentService $departmentService, CompetencyGroupService $competencyGroupService, DepartmentCompetencyGroupService $departmentCompetencyGroupService, SerializerInterface $serializer): Response
    {
        $departments = $departmentService->getAllActiveDepartments($request);
        $json = json_decode($serializer->serialize($departments, 'json', ['groups' => ['department:read']]), true);
        foreach ($json['items'] as &$department) {
            $departmentCompetencyGroups = $departmentCompetencyGroupService->getDepartmentCompetencyGroupsByDepartment($departmentService->getDepartmentById($department['id']));
            foreach ($departmentCompetencyGroups as $departmentCompetencyGroup) {
                $competencyGroup = $competencyGroupService->getCompetencyGroupById($departmentCompetencyGroup->getCompetencyGroup()->getId());
                if ($competencyGroup !== null) {
                    $department['departmentCompetencyGroups'][] = $competencyGroup;
                }
            }
        }
        $json = $serializer->serialize($json, 'json', ['groups' => ['department:read']]);
        return new JsonResponse($json, Response::HTTP_OK, [], true);
    }

    #[Route('/api/departments/{departmentId}', name: 'department_by_id', requirements: ['departmentId' => '\d+'], methods: ['GET'])]
    #[IsGranted('ROLE_LEAD')]
    public function getDepartmentById(#[CurrentUser] $user, int $departmentId, DepartmentService $departmentService, SerializerInterface $serializer): Response
    {
        if (in_array('ROLE_LEAD', $user->getRoles()) && $user->getDepartment()->getId() !== $departmentId) {
            return new JsonResponse(['message' => 'You are not authorized for this action.'], Response::HTTP_FORBIDDEN);
        }
        $department = $departmentService->getDepartmentById($departmentId);
        if ($department === null) {
            return new JsonResponse(['message' => 'Department not found'], Response::HTTP_NOT_FOUND);
        }

        $json = $serializer->serialize($department, 'json', ['groups' => ['department:read']]);
        return new JsonResponse($json, Response::HTTP_OK, [], true);
    }

    #[Route('/api/departments/create', name: 'create_department', methods: ['POST'])]
    #[IsGranted('ROLE_ADMIN')]
    public function createDepartment(DepartmentService $departmentService, DepartmentCompetencyGroupService $departmentCompetencyGroupService, CompetencyGroupService $competencyGroupService, SerializerInterface $serializer, Request $request): Response
    {
        $data = json_decode($request->getContent(), true);
        if (json_last_error() !== JSON_ERROR_NONE) {
            return new JsonResponse(['message' => 'Invalid JSON'], Response::HTTP_BAD_REQUEST);
        }

        if(!isset($data['name']) || empty(trim($data['name']))) {
            return new JsonResponse(['message' => 'Department name is necessary'], Response::HTTP_BAD_REQUEST);
        }

        if(!isset($data['lead_id']) || empty(trim($data['lead_id']))) {
            return new JsonResponse(['message' => 'Lead id is necessary'], Response::HTTP_BAD_REQUEST);
        }

        if (isset($data['description'])) {
            $data['description'] = trim($data['description']);
        } else {
            $data['description'] = null;
        }

        try {
            $department = $departmentService->createDepartment(
                trim($data['name']),
                (int)trim($data['lead_id']),
                trim($data['description']) ?? null,
                $data['users'] ?? [],
                $data['competency_groups'] ?? []
            );
        } catch (\DomainException $e) {
            return  new JsonResponse(['message' => $e->getMessage()], Response::HTTP_BAD_REQUEST);
        }
        $json = json_decode($serializer->serialize($department, 'json', ['groups' => ['department:read']]), true);
        $departmentCompetencyGroups = $departmentCompetencyGroupService->getDepartmentCompetencyGroupsByDepartment($department);
        foreach ($departmentCompetencyGroups as $departmentCompetencyGroup) {
            $json['departmentCompetencyGroups'][] = $competencyGroupService->getCompetencyGroupById($departmentCompetencyGroup->getCompetencyGroup()->getId());
        }
        $json = $serializer->serialize($json, 'json', ['groups' => ['department:read']]);
        return new JsonResponse($json, Response::HTTP_CREATED, [], true);
    }

    #[Route('/api/departments/update/{departmentId}', name: 'update_department',requirements: ['departmentId' => '\d+'], methods: ['PUT'])]
    #[IsGranted('ROLE_LEAD')]
    public function updateDepartment(#[CurrentUser] $user, int $departmentId, DepartmentService $departmentService, SerializerInterface $serializer, Request $request): Response
    {
        if (in_array('ROLE_LEAD', $user->getRoles()) && $user->getDepartment()->getId() !== $departmentId) {
            return new JsonResponse(['message' => 'You are not authorized for this action.'], Response::HTTP_FORBIDDEN);
        }
        $department = $departmentService->getDepartmentById($departmentId);
        if ($department === null) {
            return new JsonResponse(['message' => 'Department not found'], Response::HTTP_NOT_FOUND);
        }

        $data = json_decode($request->getContent(), true);
        if (json_last_error() !== JSON_ERROR_NONE) {
            return new JsonResponse(['message' => 'Invalid JSON'], Response::HTTP_BAD_REQUEST);
        }
        $updateDepartment = $departmentService->updateDepartment($department, $data);

        $json = $serializer->serialize($updateDepartment, 'json', ['groups' => ['department:read']]);
        return new JsonResponse($json, Response::HTTP_OK, [], true);
    }

    #[Route('/api/departments/delete/{departmentId}', name: 'delete_department', requirements: ['departmentId' => '\d+'], methods: ['DELETE'])]
    #[IsGranted('ROLE_LEAD')]
    public function deleteDepartment(#[CurrentUser] $user, int $departmentId, DepartmentService $departmentService): Response
    {
        if (in_array('ROLE_LEAD', $user->getRoles()) && $user->getDepartment()->getId() !== $departmentId) {
            return new JsonResponse(['message' => 'You are not authorized for this action.'], Response::HTTP_FORBIDDEN);
        }
        $department = $departmentService->getDepartmentById($departmentId);
        if ($department === null) {
            return new JsonResponse(['message' => 'Department not found'], Response::HTTP_NOT_FOUND);
        }

        $departmentService->makeInactive($department);
        return new JsonResponse(['message' => 'Department deleted'], Response::HTTP_OK);
    }

    #[Route('/api/departments/{departmentId}/competency-groups/assign/{competencyGroupId}', name: 'assign_cg_to_department', requirements: ['departmentId' => '\d+', 'competencyGroupId' => '\d+'], methods: ['POST'])]
    #[IsGranted('ROLE_LEAD')]
    public function assignCompetencyGroup(#[CurrentUser] $user, int $departmentId, int $competencyGroupId, DepartmentService $departmentService, CompetencyGroupService $competencyGroupService, DepartmentCompetencyGroupService $departmentCompetencyGroupService): Response
    {
        if (in_array('ROLE_LEAD', $user->getRoles()) && $user->getDepartment()->getId() !== $departmentId) {
            return new JsonResponse(['message' => 'You are not authorized for this action.'], Response::HTTP_FORBIDDEN);
        }
        $department = $departmentService->getDepartmentById($departmentId);
        if ($department === null) {
            return new JsonResponse(['message' => 'Department not found'], Response::HTTP_NOT_FOUND);
        }
        $competencyGroup = $competencyGroupService->getCompetencyGroupById($competencyGroupId);
        if ($competencyGroup === null) {
            return new JsonResponse(['message' => 'Competency group not found'], Response::HTTP_NOT_FOUND);
        }
        if($departmentCompetencyGroupService->getDepartmentCompetencyGroupByAll($department, $competencyGroup) !== null) {
            return new JsonResponse(['message' => 'This competency group is already assigned to this department'], Response::HTTP_BAD_REQUEST);
        }

        $departmentCompetencyGroupService->createDepartmentCompetencyGroupConnection($competencyGroup, $department);
        return new JsonResponse(['message' => 'Competency group assigned to department'], Response::HTTP_CREATED);
    }

    #[Route('/api/departments/{departmentId}/competency-groups/remove/{competencyGroupId}', name: 'remove_cg_from_department', requirements: ['departmentId' => '\d+', 'competencyGroupId' => '\d+'], methods: ['DELETE'])]
    #[IsGranted('ROLE_LEAD')]
    public function removeCompetency(#[CurrentUser] $user, int $departmentId, int $competencyGroupId, DepartmentService $departmentService, CompetencyGroupService $competencyGroupService, DepartmentCompetencyGroupService $departmentCompetencyGroupService): Response
    {
        if (in_array('ROLE_LEAD', $user->getRoles()) && $user->getDepartment()->getId() !== $departmentId) {
            return new JsonResponse(['message' => 'You are not authorized for this action.'], Response::HTTP_FORBIDDEN);
        }
        $department = $departmentService->getDepartmentById($departmentId);
        if ($department === null) {
            return new JsonResponse(['message' => 'Department not found'], Response::HTTP_NOT_FOUND);
        }
        $competencyGroup = $competencyGroupService->getCompetencyGroupById($competencyGroupId);
        if ($competencyGroup === null) {
            return new JsonResponse(['message' => 'Competency group not found'], Response::HTTP_NOT_FOUND);
        }
        if($departmentCompetencyGroupService->getDepartmentCompetencyGroupByAll($department, $competencyGroup) === null) {
            return new JsonResponse(['message' => 'This competency group is already not assigned to this department'], Response::HTTP_BAD_REQUEST);
        }

        $departmentCompetencyGroup = $departmentCompetencyGroupService->getDepartmentCompetencyGroupByAll($department, $competencyGroup);
        $departmentCompetencyGroupService->makeInactive($departmentCompetencyGroup);
        return new JsonResponse(['message' => 'Competency group removed from department'], Response::HTTP_CREATED);
    }

    #[Route('/api/departments/{departmentId}/users', name: 'get_department_users', requirements: ['departmentId' => '\d+'], methods: ['GET'])]
    #[IsGranted('ROLE_LEAD')]
    public function getDepartmentUsers(#[CurrentUser] $user, int $departmentId, DepartmentService $departmentService, UserService $userService, SerializerInterface $serializer): Response
    {
        if (in_array('ROLE_LEAD', $user->getRoles()) && $user->getDepartment()->getId() !== $departmentId) {
            return new JsonResponse(['message' => 'You are not authorized for this action.'], Response::HTTP_FORBIDDEN);
        }
        $department = $departmentService->getDepartmentById($departmentId);
        if ($department === null) {
            return new JsonResponse(['message' => 'Department not found'], Response::HTTP_NOT_FOUND);
        }

        $users = $userService->getUsersByDepartment($department);
        $json = $serializer->serialize($users, 'json', ['groups' => ['user:read', 'departmentForUser:read']]);
        return new JsonResponse($json, Response::HTTP_OK, [], true);
    }

    #[Route('/api/departments/{departmentId}/users/remove/{userId}', name: 'remove_user_from_department', requirements: ['departmentId' => '\d+', 'userId' => '\d+'], methods: ['DELETE'])]
    #[IsGranted('ROLE_LEAD')]
    public function removeUser(#[CurrentUser] $user, int $departmentId, int $userId, DepartmentService $departmentService, UserService $userService): Response
    {
        if (in_array('ROLE_LEAD', $user->getRoles()) && $user->getDepartment()->getId() !== $departmentId) {
            return new JsonResponse(['message' => 'You are not authorized for this action.'], Response::HTTP_FORBIDDEN);
        }
        $department = $departmentService->getDepartmentById($departmentId);
        if ($department === null) {
            return new JsonResponse(['message' => 'Department not found'], Response::HTTP_NOT_FOUND);
        }
        $user = $userService->getUserById($userId);
        if ($user === null) {
            return new JsonResponse(['message' => 'User not found'], Response::HTTP_NOT_FOUND);
        }
        if ($user->getDepartment()->getId() !== $departmentId) {
            return new JsonResponse(['message' => 'User is already not in this department'], Response::HTTP_NOT_FOUND);
        }

        if ($department->getLead() === $user) {
            return new JsonResponse(['message' => 'You can\'t just remove lead from department'], Response::HTTP_NOT_FOUND);
        } else {
            $userService->updateUser($user, ['department' => null]);
        }
        return new JsonResponse(['message' => 'User removed from department'], Response::HTTP_OK);
    }

    #[Route('/api/departments/{departmentId}/users/add/{userId}', name: 'add_user_to_department', requirements: ['departmentId' => '\d+', 'userId' => '\d+'], methods: ['POST'])]
    #[IsGranted('ROLE_LEAD')]
    public function addUser(#[CurrentUser] $user, int $departmentId, int $userId, DepartmentService $departmentService, UserService $userService): Response
    {
        if (in_array('ROLE_LEAD', $user->getRoles()) && $user->getDepartment()->getId() !== $departmentId) {
            return new JsonResponse(['message' => 'You are not authorized for this action.'], Response::HTTP_FORBIDDEN);
        }
        $department = $departmentService->getDepartmentById($departmentId);
        if ($department === null) {
            return new JsonResponse(['message' => 'Department not found'], Response::HTTP_NOT_FOUND);
        }
        $user = $userService->getUserById($userId);
        if ($user === null) {
            return new JsonResponse(['message' => 'User not found'], Response::HTTP_NOT_FOUND);
        }
        if ($user->getDepartment() === $departmentId) {
            return new JsonResponse(['message' => 'User already in this department'], Response::HTTP_BAD_REQUEST);
        }
        if (in_array('ROLE_ADMIN', $user->getRoles()) || in_array('ROLE_LEAD', $user->getRoles())) {
            return new JsonResponse(['message' => 'You can\'t add admin or another lead to department'], Response::HTTP_NOT_FOUND);
        }

        $userService->updateUser($user, ['department' => $department]);
        return new JsonResponse(['message' => 'User added to department'], Response::HTTP_OK);
    }

    #[Route('/api/departments/{departmentId}/lead/set/{userId}', name: 'set_lead_for_department', requirements: ['departmentId' => '\d+', 'userId' => '\d+'], methods: ['PUT'])]
    #[IsGranted('ROLE_ADMIN')]
    public function changeLead(int $departmentId, int $userId, DepartmentService $departmentService, UserService $userService): Response
    {
        $department = $departmentService->getDepartmentById($departmentId);
        if ($department === null) {
            return new JsonResponse(['message' => 'Department not found'], Response::HTTP_NOT_FOUND);
        }
        $user = $userService->getUserById($userId);
        if ($user === null) {
            return new JsonResponse(['message' => 'User not found'], Response::HTTP_NOT_FOUND);
        }
        if ($department->getLead() === $user) {
            return new JsonResponse(['message' => 'User already leads this department'], Response::HTTP_BAD_REQUEST);
        }
        $departments = $departmentService->getAllDepartments();
        if (array_any($departments, fn($department) => $department->isActive() === true && $department->getLead() === $user)) {
            return new JsonResponse(['message' => 'User already leads other department'], Response::HTTP_BAD_REQUEST);
        }
        if (in_array("ROLE_ADMIN", $user->getRoles()) || in_array("ROLE_LEAD", $user->getRoles())) {
            return new JsonResponse(['message' => 'You can\'t set admin or another lead to lead this department'], Response::HTTP_NOT_FOUND);
        }
        try {
            $departmentService->changeLead($department, $user);
        } catch (\DomainException $e) {
            return new JsonResponse(['message' => $e->getMessage()], Response::HTTP_NOT_FOUND);
        }
        return new JsonResponse(['message' => 'Lead changed for department'], Response::HTTP_OK);
    }
}
