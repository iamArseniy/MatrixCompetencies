<?php

namespace App\Controller;

use App\Entity\CompetencyGroup;
use App\Service\CompetencyGroupService;
use App\Service\CompetencyService;
use App\Service\DepartmentCompetencyGroupService;
use App\Service\DepartmentService;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\CurrentUser;
use Symfony\Component\Security\Http\Attribute\IsGranted;
use Symfony\Component\Serializer\SerializerInterface;

class CompetencyGroupController extends AbstractController
{
    #[Route('/api/competency-groups', name: 'competencyGroups',  methods: ['GET'])]
    public function getAllCompetencyGroups(Request $request, CompetencyGroupService $competencyGroupService, SerializerInterface $serializer): Response
    {
        $competencyGroups = $competencyGroupService->getAllActiveCompetencyGroups($request);
        $json = $serializer->serialize($competencyGroups, 'json', ['groups' => 'competencyGroup:read']);
        $data = json_decode($json, true);
        foreach ($data['items'] as &$item) {
            $competencyGroup = $competencyGroupService->getCompetencyGroupById($item['id']);
            $item['departments'] = $competencyGroupService->getCompetencyGroupDepartments($competencyGroup)->map(function ($department) {
                if ($department === null) {
                    return null;
                } else {
                    return ['id' => $department->getId(), 'name' => $department->getName()];
                }
            })->filter(function ($department) {
                return $department !== null;
            })->toArray();
        }
        unset($item);
        $json = $serializer->serialize($data, 'json', ['groups' => ['competencyGroup:read', 'department:read']]);
        return new JsonResponse($json, Response::HTTP_OK, [], true);
    }

    #[Route('/api/competency-groups/{competencyGroupId}', name: 'competency_group_by_id', requirements: ['competencyGroupId' => '\d+'], methods: ['GET'])]
    public function getCompetencyGroupById(int $competencyGroupId, CompetencyGroupService $competencyGroupService, SerializerInterface $serializer): Response
    {
        $competencyGroup = $competencyGroupService->getCompetencyGroupById($competencyGroupId);

        if ($competencyGroup === null) {
            return new JsonResponse(['message' => 'Competency group not found'], Response::HTTP_NOT_FOUND);
        }

        $json = json_decode($serializer->serialize($competencyGroup, 'json', ['groups' => 'competencyGroup:read']), true);
        $json['departments'] = $competencyGroupService->getCompetencyGroupDepartments($competencyGroup)->map(function ($department) {
            if ($department === null) {
                return null;
            } else {
                return ['id' => $department->getId(), 'name' => $department->getName()];
            }
        })->filter(function ($department) {
            return $department !== null;
        })->toArray();
        $json = $serializer->serialize($json, 'json', ['groups' => 'competencyGroup:read']);
        return new JsonResponse($json, Response::HTTP_OK, [], true);
    }

    #[Route('/api/competency-groups/create', name: 'create_competency_group', methods: ['POST'])]
    #[IsGranted('ROLE_LEAD')]
    public function createCompetencyGroup(#[CurrentUser] $currentUser, CompetencyGroupService $competencyGroupService, DepartmentService $departmentService, DepartmentCompetencyGroupService $departmentCompetencyGroupService, SerializerInterface $serializer, Request $request): Response
    {
        $data = json_decode($request->getContent(), true);
        if (json_last_error() !== JSON_ERROR_NONE) {
            return new JsonResponse(['message' => 'Invalid JSON'], Response::HTTP_BAD_REQUEST);
        }

        if(!isset($data['name']) || empty(trim($data['name']))) {
            return new JsonResponse(['message' => 'Competency group name is necessary'], Response::HTTP_BAD_REQUEST);
        }

        if (isset($data['description'])) {
            $data['description'] = trim($data['description']);
        } else {
            $data['description'] = null;
        }

        $competencyGroup = $competencyGroupService->createCompetencyGroup(
            trim($data['name']),
            trim($data['description']) ?? null
        );
        if (in_array('ROLE_LEAD', $currentUser->getRoles())) {
            $department = $currentUser->getDepartment();
            $departmentCompetencyGroupService->createDepartmentCompetencyGroupConnection($competencyGroup, $department);
        } else {
            if (!empty($data['departments'])) {
                foreach ($data['departments'] as $departmentId) {
                    $department = $departmentService->getDepartmentById($departmentId);
                    if ($department === null) {
                        return new JsonResponse(['message' => 'Department not found'], Response::HTTP_BAD_REQUEST);
                    }
                    if($departmentCompetencyGroupService->getDepartmentCompetencyGroupByAll($department, $competencyGroup) !== null) {
                        return new JsonResponse(['message' => 'This competency group is already assigned to this department'], Response::HTTP_BAD_REQUEST);
                    }
                    $departmentCompetencyGroupService->createDepartmentCompetencyGroupConnection($competencyGroup, $department);
                }
            }
        }

        $competencyGroup = $competencyGroupService->getCompetencyGroupById($competencyGroup->getId());
        $departments = $competencyGroupService->getCompetencyGroupDepartments($competencyGroup)->map(function ($department) {
            return ['id' => $department->getId(), 'name' => $department->getName()];
        })->toArray();

        $newData = ['competencyGroup' => $competencyGroup, 'departments' => $departments];

        $json = $serializer->serialize($newData, 'json', ['groups' => 'competencyGroup:read']);
        return new JsonResponse($json, Response::HTTP_CREATED, [], true);
    }

    #[Route('/api/competency-groups/update/{competencyGroupId}',  name: 'update_competency_group', requirements: ['competencyGroupId' => '\d+'], methods: ['PUT'])]
    #[IsGranted('ROLE_LEAD')]
    public function updateCompetencyGroup(#[CurrentUser] $currentUser, int $competencyGroupId, CompetencyGroupService $competencyGroupService, SerializerInterface $serializer, Request $request): Response
    {
        try {
            if (in_array('ROLE_LEAD', $currentUser->getRoles()) && !$competencyGroupService->isCompetencyGroupInHisDepartment($competencyGroupId, $currentUser)) {
                return new JsonResponse(['message' => 'You are not authorized for this action.'], Response::HTTP_FORBIDDEN);
            }
        } catch (\DomainException $e) {
            return  new JsonResponse(['message' => $e->getMessage()], Response::HTTP_BAD_REQUEST);
        }
        $data = json_decode($request->getContent(), true);
        if (json_last_error() !== JSON_ERROR_NONE) {
            return new JsonResponse(['message' => 'Invalid JSON'], Response::HTTP_BAD_REQUEST);
        }

        $competencyGroup = $competencyGroupService->getCompetencyGroupById($competencyGroupId);

        if ($competencyGroup === null) {
            return new JsonResponse(['message' => 'Competency group not found'], Response::HTTP_NOT_FOUND);
        }

        try {
            $updateCompetencyGroup = $competencyGroupService->updateCompetencyGroup($competencyGroup, $data);
        } catch (\DomainException $e) {
            return  new JsonResponse(['message' => $e->getMessage()], Response::HTTP_BAD_REQUEST);
        }

        $json = $serializer->serialize($updateCompetencyGroup, 'json', ['groups' => 'competencyGroup:read']);
        return new JsonResponse($json, Response::HTTP_OK, [], true);
    }

    #[Route('/api/competency-groups/delete/{competencyGroupId}',   name: 'delete_competency_group', requirements: ['competencyGroupId' => '\d+'], methods: ['DELETE'])]
    #[IsGranted('ROLE_LEAD')]
    public function deleteCompetencyGroup(#[CurrentUser] $currentUser, int $competencyGroupId, CompetencyGroupService $competencyGroupService): Response
    {
        try {
            if (in_array('ROLE_LEAD', $currentUser->getRoles()) && !$competencyGroupService->isCompetencyGroupInHisDepartment($competencyGroupId, $currentUser)) {
                return new JsonResponse(['message' => 'You are not authorized for this action.'], Response::HTTP_FORBIDDEN);
            }
        } catch (\DomainException $e) {
            return  new JsonResponse(['message' => $e->getMessage()], Response::HTTP_BAD_REQUEST);
        }
        $competencyGroup =  $competencyGroupService->getCompetencyGroupById($competencyGroupId);

        if ($competencyGroup === null) {
            return new JsonResponse(['message' => 'Competency group not found'], Response::HTTP_NOT_FOUND);
        }

        $competencyGroupService->makeInactive($competencyGroup);
        return new JsonResponse(['message' => 'Competency group deleted'], Response::HTTP_OK);
    }

    #[Route('/api/competency-groups/{competencyGroupId}/competencies/remove/{competencyId}', name: 'remove_competency_from_competency_group', requirements: ['competencyId' => '\d+', 'competencyGroupId' => '\d+'], methods: ['DELETE'])]
    #[IsGranted('ROLE_LEAD')]
    public function removeCompetencyFromCompetencyGroup(#[CurrentUser] $currentUser, int $competencyGroupId, int $competencyId, CompetencyGroupService $competencyGroupService, CompetencyService $competencyService): Response
    {
        try {
            if (in_array('ROLE_LEAD', $currentUser->getRoles()) && !$competencyGroupService->isCompetencyGroupInHisDepartment($competencyGroupId, $currentUser)) {
                return new JsonResponse(['message' => 'You are not authorized for this action.'], Response::HTTP_FORBIDDEN);
            }
        } catch (\DomainException $e) {
            return  new JsonResponse(['message' => $e->getMessage()], Response::HTTP_BAD_REQUEST);
        }
        if ($competencyGroupService->getCompetencyGroupById($competencyGroupId) === null) {
            return new JsonResponse(['message' => 'Competency group not found'], Response::HTTP_NOT_FOUND);
        }
        if ($competencyService->getCompetencyById($competencyId) === null) {
            return new JsonResponse(['message' => 'Competency not found'], Response::HTTP_NOT_FOUND);
        }
        $competency =  $competencyService->getCompetencyById($competencyId);
        if ($competency->getCompetencyGroup()->getId() !== $competencyGroupId) {
            return new JsonResponse(['message' => 'Competency is not in this competency group'], Response::HTTP_NOT_FOUND);
        }

        $competencyService->makeInactive($competency);
        return new JsonResponse(['message' => 'Competency removed from competency group'], Response::HTTP_OK);
    }

    #[Route('/api/competency-groups/department/{departmentId}', name: 'get_competency_groups_by_department', requirements: ['departmentId' => '\d+'], methods: ['GET'])]
    #[IsGranted('ROLE_LEAD')]
    public function getCompetencyGroupsByDepartment(#[CurrentUser] $currentUser, Request $request, int $departmentId, CompetencyGroupService $competencyGroupService, DepartmentCompetencyGroupService $departmentCompetencyGroupService, DepartmentService $departmentService, SerializerInterface $serializer): Response
    {
        if (in_array('ROLE_LEAD', $currentUser->getRoles()) && ($currentUser->getDepartment()->getId() !== $departmentId)) {
            return new JsonResponse(['message' => 'You are not authorized for this action.'], Response::HTTP_FORBIDDEN);
        }
        $department = $departmentService->getDepartmentById($departmentId);
        if ($department === null) {
            return new JsonResponse(['message' => 'Department not found'], Response::HTTP_NOT_FOUND);
        }

        $competencyGroupsData = $competencyGroupService->getCompetencyGroupsByDepartmentId($request, $departmentId);
        $json = json_decode($serializer->serialize($competencyGroupsData, 'json', ['groups' => ['competencyGroup:read']]), true);
        foreach ($json['items'] as &$competencyGroup) {
            $departmentCompetencyGroups = $departmentCompetencyGroupService->getDepartmentCompetencyGroupsByCompetencyGroup($competencyGroupService->getCompetencyGroupById($competencyGroup['id']));
            foreach ($departmentCompetencyGroups as $departmentCompetencyGroup) {
                $department = $departmentCompetencyGroup->getDepartment();
                if ($department !== null) {
                    $competencyGroup['departments'][] = $department;
                }
            }
        }
        $json = $serializer->serialize($json, 'json', ['groups' => ['competencyGroup:read', 'departmentForCG:read']]);
        return new JsonResponse($json, Response::HTTP_OK, [], true);
    }
}
