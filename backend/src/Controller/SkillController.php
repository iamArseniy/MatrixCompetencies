<?php

namespace App\Controller;

use App\Entity\Skill;
use App\Service\CompetencyService;
use App\Service\SkillService;
use App\Service\UserService;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\CurrentUser;
use Symfony\Component\Security\Http\Attribute\IsGranted;
use Symfony\Component\Serializer\SerializerInterface;

class SkillController extends AbstractController
{
    #[Route('/api/skills', name: 'get_all_skills', methods: ['GET'])]
    public function getAllSkills(#[CurrentUser] $currentUser, Request $request, SkillService $skillService, SerializerInterface $serializer): Response
    {
        if (in_array('ROLE_LEAD', $currentUser->getRoles()) || in_array('ROLE_EMPLOYEE', $currentUser->getRoles())) {
            $currentUserDepartment = $currentUser->getDepartment();
            if ($currentUserDepartment === null) {
                return new JsonResponse(['message' => 'You must have department to continue'], Response::HTTP_BAD_REQUEST);
            }
            $skills = $skillService->getSkillsByDepartment($currentUserDepartment, $request);
        } else {
            $skills = $skillService->getAllActiveSkills($request);
        }
        $json = $serializer->serialize($skills, 'json', ['groups' => ['skill:read', 'competencyCreate:read']]);

        return new JsonResponse($json, Response::HTTP_OK, [], true);
    }

    #[Route('/api/skills/{skillId}', name: 'get_skill_by_id', requirements: ['skillId' => '\d+'], methods: ['GET'])]
    public function getSkillById(int $skillId, SkillService $skillService, SerializerInterface $serializer): Response
    {
        $skill = $skillService->getSkillById($skillId);
        if ($skill === null) {
            return new JsonResponse(['message' => 'Skill not found'], Response::HTTP_NOT_FOUND);
        }
        $json = $serializer->serialize($skill, 'json', ['groups' => ['skill:read', 'competencyCreate:read']]);
        return new JsonResponse($json, Response::HTTP_OK, [], true);
    }

    #[Route('/api/skills/competency/{competencyId}', name: 'get_skills_by_competency_id', requirements: ['competencyId' => '\d+'], methods: ['GET'])]
    #[IsGranted('ROLE_LEAD')]
    public function getSkillsByCompetencyId(#[CurrentUser] $currentUser, Request $request, int $competencyId, SkillService $skillService, CompetencyService $competencyService, SerializerInterface $serializer): Response
    {
        $competency = $competencyService->getCompetencyById($competencyId);
        if ($competency === null) {
            return new JsonResponse(['message' => 'Competency not found'], Response::HTTP_NOT_FOUND);
        }
        if (in_array('ROLE_LEAD', $currentUser->getRoles())) {
            $currentUserDepartment = $currentUser->getDepartment();
            if ($currentUserDepartment === null) {
                return new JsonResponse(['message' => 'You must have department to continue'], Response::HTTP_BAD_REQUEST);
            }
            $competenciesUser = $competencyService->getCompetenciesByDepartment($currentUserDepartment);
            if (!in_array($competency,  $competenciesUser)) {
                return new JsonResponse(['message' => 'You are not authorized for this action.'], Response::HTTP_NOT_FOUND);
            }
        }
        $skills = $skillService->getSkillsByCompetency($competencyId, $request);

        $json = $serializer->serialize($skills, 'json', ['groups' => ['skill:read', 'competencyCreate:read']]);

        return new JsonResponse($json, Response::HTTP_OK, [], true);
    }

    #[Route('/api/skills/competency/{competencyId}/for-user', name: 'get_skills_by_competency_id_no_pagination', requirements: ['competencyId' => '\d+'], methods: ['GET'])]
    public function getSkillsByCompetencyIdWithoutPagination(Request $request, int $competencyId, SkillService $skillService, CompetencyService $competencyService, SerializerInterface $serializer): Response
    {
        $competency = $competencyService->getCompetencyById($competencyId);
        if ($competency === null) {
            return new JsonResponse(['message' => 'Competency not found'], Response::HTTP_NOT_FOUND);
        }

        $skills = $skillService->getSkillsByCompetencyWithoutPagination($competency);

        $json = $serializer->serialize($skills, 'json', ['groups' => ['skill:read', 'competencyCreate:read']]);

        return new JsonResponse($json, Response::HTTP_OK, [], true);
    }

    #[Route('/api/skills/create', name: 'create_skill', methods: ['POST'])]
    #[IsGranted('ROLE_LEAD')]
    public function createSkill(#[CurrentUser] $currentUser, Request $request, SkillService $skillService, CompetencyService $competencyService, SerializerInterface $serializer): Response
    {
        $data = json_decode($request->getContent(), true);
        if (json_last_error() !== JSON_ERROR_NONE) {
            return new JsonResponse(['message' => 'Invalid JSON'], Response::HTTP_BAD_REQUEST);
        }
        if (!isset($data['name']) || empty(trim(($data['name'])))) {
            return new JsonResponse(['message' => 'Missing name field'], Response::HTTP_BAD_REQUEST);
        }
        if (!isset($data['priority']) || empty(trim(($data['priority'])))) {
            return new JsonResponse(['message' => 'Missing Priority field'], Response::HTTP_BAD_REQUEST);
        }
        $priority = $data['priority'];
        if (!in_array($priority, [1, 2, 3], true)) {
            return new JsonResponse(['message' => 'Wrong priority value. It must be integer 1-3.'], Response::HTTP_BAD_REQUEST);
        }
        if (!isset($data['competencyId'])) {
            return new JsonResponse(['message' => 'Missing Competency field'], Response::HTTP_BAD_REQUEST);
        }
        if (!empty($data['competencyId'])) {
            $competency = $competencyService->getCompetencyById($data['competencyId']);
            if ($competency === null) {
                return new JsonResponse(['message' => 'Competency not found'], Response::HTTP_NOT_FOUND);
            }
        }
        if (in_array('ROLE_LEAD', $currentUser->getRoles())) {
            $currentUserDepartment = $currentUser->getDepartment();
            if ($currentUserDepartment === null) {
                return new JsonResponse(['message' => 'You must have department to continue'], Response::HTTP_BAD_REQUEST);
            }
            $competenciesUser = $competencyService->getCompetenciesByDepartment($currentUserDepartment);
            if (!in_array($competency,  $competenciesUser)) {
                return new JsonResponse(['message' => 'You are not authorized for this action.'], Response::HTTP_NOT_FOUND);
            }
        }

        try {
            $skill = $skillService->createSkill(
                $data['name'],
                $data['description'] ?? null,
                $data['priority'],
                $data['competencyId']
            );
        } catch (\DomainException $e) {
            return new JsonResponse(['message' => $e->getMessage()], Response::HTTP_CONFLICT);
        }
        $json = $serializer->serialize($skill, 'json', ['groups' => ['skill:read', 'competencyCreate:read']]);
        return new JsonResponse($json, Response::HTTP_CREATED, [], true);
    }

    #[Route('/api/skills/update/{skillId}', name: 'update_skill', requirements: ['skillId' => '\d+'], methods: ['PUT'])]
    #[IsGranted('ROLE_LEAD')]
    public function updateSkill(#[CurrentUser] $currentUser, int $skillId, SkillService $skillService, Request $request, SerializerInterface $serializer): Response
    {
        $skill = $skillService->getSkillById($skillId);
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

        $data = json_decode($request->getContent(), true);
        if (json_last_error() !== JSON_ERROR_NONE) {
            return new JsonResponse(['message' => 'Invalid JSON'], Response::HTTP_BAD_REQUEST);
        }
        try {
            $updated = $skillService->updateSkill($skill, $data);
        } catch (\DomainException $e) {
            return new JsonResponse(['message' => $e->getMessage()], Response::HTTP_BAD_REQUEST);
        }
        $json = $serializer->serialize($updated, 'json', ['groups' => ['skill:read', 'competencyCreate:read']]);
        return new JsonResponse($json, Response::HTTP_OK, [], true);
    }

    #[Route('/api/skills/delete/{skillId}', name: 'delete_skill', requirements: ['skillId' => '\d+'], methods: ['DELETE'])]
    #[IsGranted('ROLE_LEAD')]
    public function deleteSkill(#[CurrentUser] $currentUser, int $skillId, SkillService $skillService, SerializerInterface $serializer, Request $request): Response
    {
        $skill = $skillService->getSkillById($skillId);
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

        $skillService->makeInactive($skill);
        return new JsonResponse(['message' => 'Skill deactivated'], Response::HTTP_OK, []);
    }

}
