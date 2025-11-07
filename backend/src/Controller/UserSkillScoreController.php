<?php

namespace App\Controller;

use App\Event\NewUserSkillScoreCalculatedEvent;
use App\Repository\UserRepository;
use App\Service\ExerciseService;
use App\Service\UserSkillScoreService;
use App\Service\UserService;
use App\Service\SkillService;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\Security\Http\Attribute\CurrentUser;
use Symfony\Component\Security\Http\Attribute\IsGranted;
use Symfony\Component\Serializer\SerializerInterface;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Contracts\EventDispatcher\EventDispatcherInterface;

class UserSkillScoreController extends AbstractController
{
    #[Route('/api/users-skill-scores', name: 'get_user_skill_scores', methods: ['GET'])]
    public function getAllUserSkillScore(
        Request               $request,
        UserSkillScoreService $userSkillScoreService,
        SerializerInterface   $serializer
    ): Response {
        $userSkillScores = $userSkillScoreService->getAllUserSkillScores($request);
        $json = $serializer->serialize(
            $userSkillScores,
            'json',
            ['groups' => ['userSkillScore:read', 'user:read', 'skill:read']]
        );

        return new JsonResponse($json, Response::HTTP_OK, [], true);
    }

    #[Route('/api/user-skill-scores/create/users/{userId}/skills/{skillId}',
        name: 'create_user_skill_score',
        requirements: ['userId' => '\d+', 'skillId' => '\d+'],
        methods: ['POST']
    )]
    public function createUserSkillScore(
        int                   $userId,
        int                   $skillId,
        Request               $request,
        UserSkillScoreService $userSkillScoreService,
        UserService           $userService,
        SkillService          $skillService,
        SerializerInterface   $serializer
    ): Response {
        $user = $userService->getUserById($userId);
        if ($user === null) {
            return new JsonResponse(['message' => 'User not found'], Response::HTTP_NOT_FOUND);
        }
        $skill = $skillService->getSkillById($skillId);
        if ($skill === null) {
            return new JsonResponse(['message' => 'Skill not found'], Response::HTTP_NOT_FOUND);
        }

        if ($userSkillScoreService->getOneByUserAndSkill($user, $skill) !== null) {
            return new JsonResponse(
                ['message' => 'UserSkillScore already exists for this user and skill'],
                Response::HTTP_BAD_REQUEST
            );
        }

        $data = json_decode($request->getContent(), true) ?: [];
        if (json_last_error() !== JSON_ERROR_NONE) {
            return new JsonResponse(['message' => 'Invalid JSON'], Response::HTTP_BAD_REQUEST);
        }

        if (array_key_exists('score', $data)) {
            $raw = $data['score'];
            if ($raw === null || (is_string($raw) && trim($raw) === '')) {
                $score = null;
            } elseif (!is_numeric($raw) || $raw < 1 || $raw > 10) {
                return new JsonResponse(
                    ['message' => 'score must be a number between 1 and 10 or omitted'],
                    Response::HTTP_BAD_REQUEST
                );
            } else {
                $score = (float)$raw;
            }
        } else {
            $score = null;
        }

        if (array_key_exists('userMark', $data)) {
            $raw = $data['userMark'];
            if ($raw === null || (is_string($raw) && trim($raw) === '')) {
                $userMark = null;
            } elseif (!is_numeric($raw) || $raw < 1 || $raw > 10) {
                return new JsonResponse(
                    ['message' => 'userMark must be a number between 1 and 10 or omitted'],
                    Response::HTTP_BAD_REQUEST
                );
            } else {
                $userMark = (float)$raw;
            }
        } else {
            $userMark = null;
        }

        if (array_key_exists('leadMark', $data)) {
            $raw = $data['leadMark'];
            if ($raw === null || (is_string($raw) && trim($raw) === '')) {
                $leadMark = null;
            } elseif (!is_numeric($raw) || $raw < 1 || $raw > 10) {
                return new JsonResponse(
                    ['message' => 'leadMark must be a number between 1 and 10 or omitted'],
                    Response::HTTP_BAD_REQUEST
                );
            } else {
                $leadMark = (float)$raw;
            }
        } else {
            $leadMark = null;
        }

        $rawComment = $data['leadMarkComment'] ?? null;
        if ($rawComment !== null && is_string($rawComment) && trim($rawComment) === '') {
            $leadComment = null;
        } else {
            $leadComment = $rawComment;
        }


        $userSkillScore = $userSkillScoreService->createUserSkillScore(
            $user,
            $skill,
            $score,
            $userMark,
            $leadMark,
            $leadComment
        );

        $json = $serializer->serialize(
            $userSkillScore,
            'json',
            ['groups' => ['userSkillScore:read', 'user:read', 'skill:read']]
        );

        return new JsonResponse($json, Response::HTTP_CREATED, [], true);
    }


    #[Route(
        '/api/user-skill-scores/update/{userSkillScoreId}',
        name: 'update_user_skill_score',
        requirements: ['userSkillScoreId' => '\d+'],
        methods: ['PUT']
    )]
    public function updateUserSkillScore(
        int                   $userSkillScoreId,
        Request               $request,
        UserSkillScoreService $userSkillScoreService,
        SerializerInterface   $serializer
    ): Response {
        $userSkillScore = $userSkillScoreService->getById($userSkillScoreId);
        if ($userSkillScore === null) {
            return new JsonResponse(
                ['message' => 'UserSkillScore not found'],
                Response::HTTP_NOT_FOUND
            );
        }

        $data = json_decode($request->getContent(), true) ?: [];
        if (json_last_error() !== JSON_ERROR_NONE) {
            return new JsonResponse(['message' => 'Invalid JSON'], Response::HTTP_BAD_REQUEST);
        }

        if (array_key_exists('score', $data) && $data['score'] !== null && trim((string)$data['score']) !== '') {
            if (!is_numeric($data['score']) || $data['score'] < 1 || $data['score'] > 10) {
                return new JsonResponse(
                    ['message' => 'score must be a number between 1 and 10 or omitted'],
                    Response::HTTP_BAD_REQUEST
                );
            }
        }
        if (array_key_exists('userMark', $data) && $data['userMark'] !== null && trim((string)$data['userMark']) !== '') {
            if (!is_numeric($data['userMark']) || $data['userMark'] < 1 || $data['userMark'] > 10) {
                return new JsonResponse(
                    ['message' => 'userMark must be a number between 1 and 10 or omitted'],
                    Response::HTTP_BAD_REQUEST
                );
            }
        }
        if (array_key_exists('leadMark', $data) && $data['leadMark'] !== null && trim((string)$data['leadMark']) !== '') {
            if (!is_numeric($data['leadMark']) || $data['leadMark'] < 1 || $data['leadMark'] > 10) {
                return new JsonResponse(
                    ['message' => 'leadMark must be a number between 1 and 10 or omitted'],
                    Response::HTTP_BAD_REQUEST
                );
            }
        }

        if (array_key_exists('leadMarkComment', $data) && is_string($data['leadMarkComment'])) {
            $data['leadMarkComment'] = trim($data['leadMarkComment']) === ''
                ? null
                : $data['leadMarkComment'];
        }

        $updated = $userSkillScoreService->updateUserSkillScore($userSkillScore, $data);

        $json = $serializer->serialize(
            $updated,
            'json',
            ['groups' => ['userSkillScore:read', 'user:read', 'skill:read']]
        );

        return new JsonResponse($json, Response::HTTP_OK, [], true);
    }

    #[Route(
        '/api/user-skill-scores/users/current-user/skills/{skillId}/set-user-mark',
        name: 'set_user_skill_score_user_mark',
        requirements: ['userId' => '\d+', 'skillId' => '\d+'],
        methods: ['POST']
    )]
    public function setUserMark(
        #[CurrentUser]        $user,
        int                   $skillId,
        Request               $request,
        UserSkillScoreService $userSkillScoreService,
        UserService           $userService,
        SkillService          $skillService,
        SerializerInterface   $serializer
    ): Response {
        $data = json_decode($request->getContent(), true) ?? [];
        if (json_last_error() !== JSON_ERROR_NONE) {
            return new JsonResponse(['message' => 'Invalid JSON'], Response::HTTP_BAD_REQUEST);
        }

        if (!array_key_exists('userMark', $data)
            || !is_numeric($data['userMark'])
            || $data['userMark'] < 1
            || $data['userMark'] > 10
        ) {
            return new JsonResponse(
                ['message' => 'userMark must be a number between 1 and 10'],
                Response::HTTP_BAD_REQUEST
            );
        }
        $userMark = (float)$data['userMark'];

        if ($user === null) {
            return new JsonResponse(['message' => 'User not found'], Response::HTTP_NOT_FOUND);
        }

        $skill = $skillService->getSkillById($skillId);
        if ($skill === null) {
            return new JsonResponse(['message' => 'Skill not found'], Response::HTTP_NOT_FOUND);
        }

        try {
            $userSkillScore = $userSkillScoreService->setUserMark(
                $user,
                $skill,
                $userMark
            );

        }catch (\DomainException $e){
            return new JsonResponse(
                ['message' => $e->getMessage()],
                Response::HTTP_BAD_REQUEST
            );
        }

        $json = $serializer->serialize(
            $userSkillScore,
            'json',
            ['groups' => ['userSkillScore:read', 'user:read', 'skill:read']]
        );

        return new JsonResponse($json, Response::HTTP_OK, [], true);
    }

    #[Route(
        '/api/user-skill-scores/users/{userId}/skills/{skillId}/set-lead-mark',
        name: 'set_user_skill_score_lead_mark',
        requirements: ['userId' => '\d+', 'skillId' => '\d+'],
        methods: ['POST']
    )]
    #[IsGranted('ROLE_LEAD')]
    public function setLeadMark(
        #[CurrentUser] $currentUser,
        int                   $userId,
        int                   $skillId,
        Request               $request,
        UserSkillScoreService $userSkillScoreService,
        UserService           $userService,
        SkillService          $skillService,
        SerializerInterface   $serializer,
        EventDispatcherInterface $eventDispatcher
    ): Response {
        $data = json_decode($request->getContent(), true) ?? [];
        if (json_last_error() !== JSON_ERROR_NONE) {
            return new JsonResponse(['message' => 'Invalid JSON'], Response::HTTP_BAD_REQUEST);
        }

        if (!array_key_exists('leadMark', $data)
            || !is_numeric($data['leadMark'])
            || $data['leadMark'] < 1
            || $data['leadMark'] > 10
        ) {
            return new JsonResponse(
                ['message' => 'leadMark must be a number between 1 and 10'],
                Response::HTTP_BAD_REQUEST
            );
        }
        $leadMark    = (float)$data['leadMark'];
        $leadComment = isset($data['leadMarkComment']) && trim($data['leadMarkComment']) !== ''
            ? $data['leadMarkComment']
            : null;

        try {
            if (in_array('ROLE_LEAD', $currentUser->getRoles()) &&
                !$userService->isUserInSameDepartment($currentUser->getId(), $userId)) {
                return new JsonResponse(['message' => 'You are not authorized for this action.'], Response::HTTP_FORBIDDEN);
            }
        } catch (\DomainException $exception) {
            return new JsonResponse(['message' => $exception->getMessage()], Response::HTTP_BAD_REQUEST);
        }

        $user = $userService->getUserById($userId);
        if ($user === null) {
            return new JsonResponse(['message' => 'User not found'], Response::HTTP_NOT_FOUND);
        }

        $skill = $skillService->getSkillById($skillId);
        if ($skill === null) {
            return new JsonResponse(['message' => 'Skill not found'], Response::HTTP_NOT_FOUND);
        }

        $userSkillScore = $userSkillScoreService->setLeadMark(
            $user,
            $skill,
            $leadMark,
            $leadComment
        );

        $json = $serializer->serialize(
            $userSkillScore,
            'json',
            ['groups' => ['userSkillScore:read', 'user:read', 'skill:read']]
        );

        $event = new NewUserSkillScoreCalculatedEvent($user, $skill->getCompetency(), true);
        $eventDispatcher->dispatch($event, $event::NAME);

        return new JsonResponse($json, Response::HTTP_OK, [], true);
    }

    #[Route(
        '/api/user-skill-scores/user/{userId}/average-mark',
        name: 'get_avg_user_mark',
        requirements: ['userId' => '\d+'],
        methods: ['GET']
    )]
    #[IsGranted('ROLE_LEAD')]
    public function getAverageUserMark(
        #[CurrentUser] $currentUser,
        int                      $userId,
        UserService              $userService,
        UserSkillScoreService    $userSkillScoreService
    ): Response {
        try {
            if (in_array('ROLE_LEAD', $currentUser->getRoles()) &&
                !$userService->isUserInSameDepartment($currentUser->getId(), $userId)) {
                return new JsonResponse(['message' => 'You are not authorized for this action.'], Response::HTTP_FORBIDDEN);
            }
        } catch (\DomainException $exception) {
            return new JsonResponse(['message' => $exception->getMessage()], Response::HTTP_BAD_REQUEST);
        }
        $user = $userService->getUserById($userId);
        if ($user === null) {
            return new JsonResponse(['message' => 'User not found'], Response::HTTP_NOT_FOUND);
        }

        $average = $userSkillScoreService->getAverageUserMarkByEmployee($user);
        return new JsonResponse(['averageUserMark' => $average], Response::HTTP_OK);
    }

    #[Route(
        '/api/user-skill-scores/skill/{skillId}/average-score',
        name: 'get_avg_score_by_skill',
        requirements: ['skillId' => '\d+'],
        methods: ['GET']
    )]
    #[IsGranted('ROLE_LEAD')]
    public function getAverageScoreBySkill(
        #[CurrentUser] $currentUser,
        int                       $skillId,
        SkillService              $skillService,
        UserSkillScoreService     $userSkillScoreService,
        Request $request
    ): Response {
        $skill = $skillService->getSkillById($skillId);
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

        if ($skill === null) {
            return new JsonResponse(['message' => 'Skill not found'], Response::HTTP_NOT_FOUND);
        }

        $average = $userSkillScoreService->getAverageScoreBySkill($skill);
        return new JsonResponse(['averageScore' => $average], Response::HTTP_OK);
    }

    #[Route(
        '/api/user-skill-scores/pending',
        name: 'get_all_pending_user_marks',
        methods: ['GET']
    )]
    #[IsGranted('ROLE_LEAD')]
    public function getAllPendingUserMarks(
        UserSkillScoreService $userSkillScoreService,
        SerializerInterface   $serializer,
        Request $request,
    ): Response {
        $currentUser = $this->getUser();
        $isAdmin = in_array('ROLE_ADMIN', $currentUser->getRoles());
        $leadDepartmentId = $currentUser->getDepartment()->getId();

        $paginationResult = $userSkillScoreService->getAllPendingUserMarks($request);
        $pending = $paginationResult['items'];
        $meta = $paginationResult['meta'];

        $response = [];
        foreach ($pending as $mark) {
            $user = $mark->getEmployee();

            if ($isAdmin || $user->getDepartment()->getId() === $leadDepartmentId) {
                $skill = $mark->getSkill();
                $response[] = [
                    'id' => $mark->getId(),
                    'user' => [
                        'id' => $user->getId(),
                        'firstName' => $user->getFirstName(),
                        'lastName' => $user->getLastName(),
                        'patronymic' => $user->getPatronymic(),
                    ],
                    'skill' => [
                        'id' => $skill->getId(),
                        'name' => $skill->getName(),
                    ],
                    'score' => $mark->getScore(),
                    'userMark' => $mark->getUserMark(),
                    'userMarkSetAt' => $mark->getUserMarkSetAt(),
                    'leadMark' => $mark->getLeadMark(),
                    'leadMarkComment' => $mark->getLeadMarkComment(),
                    'isUserMarkAccepted' => $mark->isUserMarkAccepted(),
                ];
            }
        }

        $finalResponse = [
            'items' => $response,
            'meta' => $meta,
        ];

        $json = $serializer->serialize($finalResponse, 'json');

        return new JsonResponse($json, Response::HTTP_OK, [], true);
    }


    #[Route('/api/user-skill-scores/users/{userId}/skills/{skillId}',
        name: 'get_user_skill_score_by_user_and_skill',
        requirements: ['userId' => '\d+', 'skillId' => '\d+'],
        methods: ['GET']
    )]
    #[IsGranted('ROLE_LEAD')]
    public function getUserSkillScoreByUserAndSkill(
        #[CurrentUser] $currentUser,
        int                 $userId,
        int                 $skillId,
        UserSkillScoreService $userSkillScoreService,
        UserService         $userService,
        SkillService        $skillService,
        SerializerInterface $serializer
    ): Response {
        try {
            if (in_array('ROLE_LEAD', $currentUser->getRoles()) &&
                !$userService->isUserInSameDepartment($currentUser->getId(), $userId)) {
                return new JsonResponse(['message' => 'You are not authorized for this action.'], Response::HTTP_FORBIDDEN);
            }
        } catch (\DomainException $exception) {
            return new JsonResponse(['message' => $exception->getMessage()], Response::HTTP_BAD_REQUEST);
        }

        $user = $userService->getUserById($userId);
        if ($user === null) {
            return new JsonResponse(
                ['message' => 'User not found'],
                Response::HTTP_NOT_FOUND
            );
        }

        $skill = $skillService->getSkillById($skillId);
        if ($skill === null) {
            return new JsonResponse(
                ['message' => 'Skill not found'],
                Response::HTTP_NOT_FOUND
            );
        }

        $uss = $userSkillScoreService->getOneByUserAndSkill($user, $skill);
        if ($uss === null) {
            return new JsonResponse(
                ['message' => 'UserSkillScore not found for this user and skill'],
                Response::HTTP_NOT_FOUND
            );
        }

        $json = $serializer->serialize(
            $uss,
            'json',
            ['groups' => ['userSkillScore:read', 'user:read', 'skill:read']]
        );

        return new JsonResponse($json, Response::HTTP_OK, [], true);
    }
}
