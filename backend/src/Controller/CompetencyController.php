<?php

namespace App\Controller;

use App\Enum\CompetencyType;
use App\Service\CompetencyGroupService;
use App\Service\DepartmentService;
use App\Service\SkillService;
use DomainException;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Security\Http\Attribute\CurrentUser;
use Symfony\Component\Security\Http\Attribute\IsGranted;
use Symfony\Component\Serializer\SerializerInterface;
use App\Service\CompetencyService;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class CompetencyController extends AbstractController
{
    #[Route('/api/competencies', name: 'all_competencies',  methods: ['GET'])]
    public function getAllCompetencies(#[CurrentUser] $currentUser, DepartmentService $departmentService, Request $request, CompetencyService $competencyService, SerializerInterface $serializer): Response
    {
        if (in_array('ROLE_LEAD', $currentUser->getRoles()) || in_array('ROLE_EMPLOYEE', $currentUser->getRoles())) {
            $competencyGroups = $departmentService->getDepartmentCompetencyGroups($currentUser->getDepartment());
            $competencies = $competencyService->getAllActiveCompetenciesForLead($request, $competencyGroups);
        } else {
            $competencies = $competencyService->getAllActiveCompetencies($request);
        }
        $json = $serializer->serialize($competencies, 'json', ['groups' => ['competency:read']]);
        return new JsonResponse($json, Response::HTTP_OK, [], true);
    }

    #[Route('/api/competencies-no-pagination', name: 'all_competencies_no_pagination',  methods: ['GET'])]
    #[IsGranted('ROLE_LEAD')]
    public function getAllActiveCompetenciesWithoutPagination(#[CurrentUser] $currentUser, DepartmentService $departmentService, CompetencyService $competencyService, SerializerInterface $serializer): Response
    {
        if (in_array('ROLE_LEAD', $currentUser->getRoles())) {
            $competencyGroups = $departmentService->getDepartmentCompetencyGroups($currentUser->getDepartment());
            $competencies = $competencyService->getAllActiveCompetenciesWithoutPaginationForLead($competencyGroups);
        } else {
            $competencies = $competencyService->getAllActiveCompetenciesWithoutPagination();
        }
        $json =  $serializer->serialize($competencies, 'json', ['groups' => ['competency:read']]);
        return new JsonResponse($json, Response::HTTP_OK, [], true);
    }

    #[Route('/api/competencies/{competencyId}', name: 'competency_by_id', requirements: ['competencyId' => '\d+'],  methods: ['GET'])]
    public function getCompetencyById(int $competencyId, CompetencyService $competencyService, SerializerInterface $serializer): Response
    {
        $competency = $competencyService->getCompetencyById($competencyId);
        if ($competency === null) {
            return new JsonResponse(["message" => "Competency not found"], Response::HTTP_NOT_FOUND);
        }

        $json = $serializer->serialize($competency, 'json', ['groups' => ['competency:read']]);
        return new JsonResponse($json, Response::HTTP_OK, [], true);
    }

    #[Route('/api/competencies/create', name: 'add_competency', methods: ['POST'])]
    #[IsGranted('ROLE_LEAD')]
    public function createCompetency(#[CurrentUser] $currentUser, CompetencyGroupService $competencyGroupService, CompetencyService $competencyService, Request $request, SerializerInterface $serializer): Response
    {
        $data = json_decode($request->getContent(), true);
        if (json_last_error() !== JSON_ERROR_NONE) {
            return new JsonResponse(['message' => 'Invalid JSON'], Response::HTTP_BAD_REQUEST);
        }

        if (!isset($data['name']) || empty(trim($data['name']))) {
            return new JsonResponse(["message" => "Competency name is required"], Response::HTTP_BAD_REQUEST);
        }

        if (!isset($data['competency_group_id']) || empty(trim($data['competency_group_id'])) || !(preg_match('/^\d+$/', trim($data['competency_group_id'])))) {
            return new JsonResponse(["message" => "competency_group_id is required"], Response::HTTP_BAD_REQUEST);
        }

        try {
            if (in_array('ROLE_LEAD', $currentUser->getRoles()) && !$competencyGroupService->isCompetencyGroupInHisDepartment($data['competency_group_id'], $currentUser)) {
                return new JsonResponse(['message' => 'You are not authorized for this action.'], Response::HTTP_FORBIDDEN);
            }
        } catch (\DomainException $e) {
            return  new JsonResponse(['message' => $e->getMessage()], Response::HTTP_BAD_REQUEST);
        }

        if (!isset($data['type']) || empty(trim($data['type'])) || (trim($data['type']) != CompetencyType::SOFT->value && trim($data['type']) !=CompetencyType::HARD->value)) {
            return new JsonResponse(["message" => "Right competency type is required"], Response::HTTP_BAD_REQUEST);
        }

        if (isset($data['description'])) {
            $data['description'] = trim($data['description']);
        } else {
            $data['description'] = null;
        }

        try {
            $competency = $competencyService->createCompetency(
                trim($data['name']),
                (int)trim($data['competency_group_id']),
                trim($data['type']),
                trim($data['description']) ?? null
            );
        } catch (\Exception $e) {
            return new JsonResponse(["message" => $e->getMessage()], Response::HTTP_BAD_REQUEST);
        }

        $json = $serializer->serialize($competency, 'json', ['groups' => ['competencyCreate:read']]);

        return new JsonResponse($json, Response::HTTP_CREATED, [], true);
    }

    #[Route('/api/competencies/update/{competencyId}', name: 'update_competency', requirements: ['competencyId' => '\d+'], methods: ['PUT'])]
    #[IsGranted('ROLE_LEAD')]
    public function updateCompetency(#[CurrentUser] $currentUser, CompetencyGroupService $competencyGroupService, int $competencyId, CompetencyService $competencyService, Request $request, SerializerInterface $serializer): Response
    {
        $competency = $competencyService->getCompetencyById($competencyId);
        if ($competency === null) {
            return new JsonResponse(["message" => "Competency not found"], Response::HTTP_NOT_FOUND);
        }
        try {
            if (in_array('ROLE_LEAD', $currentUser->getRoles()) && !$competencyGroupService->isCompetencyGroupInHisDepartment($competency->getCompetencyGroup()->getId(), $currentUser)) {
                return new JsonResponse(['message' => 'You are not authorized for this action.'], Response::HTTP_FORBIDDEN);
            }
        } catch (\DomainException $e) {
            return  new JsonResponse(['message' => $e->getMessage()], Response::HTTP_BAD_REQUEST);
        }
        $data = json_decode($request->getContent(), true);
        if (json_last_error() !== JSON_ERROR_NONE) {
            return new JsonResponse(['message' => 'Invalid JSON'], Response::HTTP_BAD_REQUEST);
        }

        try {
            $updateCompetency = $competencyService->updateCompetency($competency, $data);
        } catch (DomainException $e) {
            return new JsonResponse(["message" => $e->getMessage()], Response::HTTP_BAD_REQUEST);
        }

        $json = $serializer->serialize($updateCompetency, 'json', ['groups' => ['competency:read']]);

        return new JsonResponse($json, Response::HTTP_OK, [], true);
    }

    #[Route('/api/competencies/delete/{competencyId}', name: 'delete_competency', requirements: ['competencyId' => '\d+'], methods: ['DELETE'])]
    #[IsGranted('ROLE_LEAD')]
    public function deleteCompetency(#[CurrentUser] $currentUser, CompetencyGroupService $competencyGroupService, int $competencyId, CompetencyService $competencyService): Response
    {
        $competency = $competencyService->getCompetencyById($competencyId);
        if ($competency === null) {
            return new JsonResponse(["message" => "Competency not found"], Response::HTTP_NOT_FOUND);
        }
        try {
            if (in_array('ROLE_LEAD', $currentUser->getRoles()) && !$competencyGroupService->isCompetencyGroupInHisDepartment($competency->getCompetencyGroup()->getId(), $currentUser)) {
                return new JsonResponse(['message' => 'You are not authorized for this action.'], Response::HTTP_FORBIDDEN);
            }
        } catch (\DomainException $e) {
            return  new JsonResponse(['message' => $e->getMessage()], Response::HTTP_BAD_REQUEST);
        }
        $competencyService->makeInactive($competency);

        return new JsonResponse(["message" => "Competency successfully deleted"], Response::HTTP_OK);
    }

    #[Route('/api/competencies/{competencyId}/skills/remove/{skillId}', name: 'remove_skill_from_competency', requirements: ['competencyId' => '\d+', 'skillId' => '\d+'], methods: ['DELETE'])]
    #[IsGranted('ROLE_LEAD')]
    public function removeSkillFromCompetency(#[CurrentUser] $currentUser, CompetencyGroupService $competencyGroupService, int $competencyId, int $skillId, CompetencyService $competencyService, SkillService $skillService): Response
    {
        $competency = $competencyService->getCompetencyById($competencyId);
        if ($competency === null) {
            return new JsonResponse(["message" => "Competency not found"], Response::HTTP_NOT_FOUND);
        }
        try {
            if (in_array('ROLE_LEAD', $currentUser->getRoles()) && !$competencyGroupService->isCompetencyGroupInHisDepartment($competency->getCompetencyGroup()->getId(), $currentUser)) {
                return new JsonResponse(['message' => 'You are not authorized for this action.'], Response::HTTP_FORBIDDEN);
            }
        } catch (\DomainException $e) {
            return  new JsonResponse(['message' => $e->getMessage()], Response::HTTP_BAD_REQUEST);
        }

        $skill = $skillService->getSkillById($skillId);
        if ($skill === null) {
            return new JsonResponse(["message" => "Skill not found"], Response::HTTP_NOT_FOUND);
        }

        $skillService->makeInactive($skill);
        return new JsonResponse(["message" => "Skill successfully removed from competency"], Response::HTTP_OK);
    }

    #[Route('/api/competencies/competencyGroup/{competencyGroupId}', name: 'competencies_by_competency_group_id', requirements: ['competencyGroupId' => '\d+'], methods: ['GET'])]
    #[IsGranted('ROLE_LEAD')]
    public function getCompetencyByCompetencyGroupId(#[CurrentUser] $currentUser, Request $request, int $competencyGroupId, CompetencyService $competencyService, CompetencyGroupService $competencyGroupService, SerializerInterface $serializer): Response
    {
        try {
            if (in_array('ROLE_LEAD', $currentUser->getRoles()) && !$competencyGroupService->isCompetencyGroupInHisDepartment($competencyGroupId, $currentUser)) {
                return new JsonResponse(['message' => 'You are not authorized for this action.'], Response::HTTP_FORBIDDEN);
            }
        } catch (\DomainException $e) {
            return  new JsonResponse(['message' => $e->getMessage()], Response::HTTP_BAD_REQUEST);
        }
        $competencyGroup = $competencyGroupService->getCompetencyGroupById($competencyGroupId);
        if ($competencyGroup === null) {
            return new JsonResponse(['message' => 'Competency group not found'], Response::HTTP_NOT_FOUND);
        }

        $competencies = $competencyService->getAllCompetencyByCompetencyGroupId($request, $competencyGroupId);
        $json = $serializer->serialize($competencies, 'json', ['groups' => ['competency:read']]);
        return new JsonResponse($json, Response::HTTP_OK, [], true);
    }

    #[Route('/api/competencies/competencyGroup/{competencyGroupId}/for-user', name: 'competencies_by_competency_group_id_no_pagination', requirements: ['competencyGroupId' => '\d+'], methods: ['GET'])]
    public function getCompetencyByCompetencyGroupIdWithoutPagination(int $competencyGroupId, CompetencyService $competencyService, CompetencyGroupService $competencyGroupService, SerializerInterface $serializer): Response
    {
        $competencyGroup = $competencyGroupService->getCompetencyGroupById($competencyGroupId);
        if ($competencyGroup === null) {
            return new JsonResponse(['message' => 'Competency group not found'], Response::HTTP_NOT_FOUND);
        }

        $competencies = $competencyService->getCompetenciesByCompetencyGroup($competencyGroup);
        $json = $serializer->serialize($competencies, 'json', ['groups' => ['competency:read']]);
        return new JsonResponse($json, Response::HTTP_OK, [], true);
    }
}
