<?php

namespace App\Controller;

use App\Command\CreateTestQuestionCommand;
use App\Entity\AnswerOption;
use App\Entity\TestQuestion;
use App\Enum\TestQuestionType;
use App\Service\AnswerOptionService;
use App\Service\SkillService;
use App\Service\TestQuestionService;
use App\UseCase\CreateTestQuestionUseCase;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\CurrentUser;
use Symfony\Component\Security\Http\Attribute\IsGranted;
use Symfony\Component\Serializer\SerializerInterface;
use Symfony\Component\HttpFoundation\JsonResponse;

class TestQuestionController extends AbstractController
{
    #[Route('/api/test-questions', name: "get_all_test_questions", methods: ['GET'])]
    #[IsGranted('ROLE_LEAD')]
    public function getAllTestQuestions(#[CurrentUser] $currentUser, Request $request, TestQuestionService $testQuestionService, SkillService $skillService, SerializerInterface $serializer): Response
    {

        if (in_array('ROLE_LEAD', $currentUser->getRoles())) {
            $currentUserDepartment = $currentUser->getDepartment();
            if ($currentUserDepartment === null) {
                return new JsonResponse(['message' => 'You must have department to continue'], Response::HTTP_BAD_REQUEST);
            }
            $skills = $skillService->getSkillsByDepartment($currentUserDepartment, $request)['items'];
            $testQuestions = $testQuestionService->getAllTestQuestionsBySkills($skills, $request);
        } else {
            $testQuestions = $testQuestionService->getAllActiveTestQuestions($request);
        }

        $json = $serializer->serialize($testQuestions, 'json', ['groups' => ['testQuestion:read', 'answerOption:read']]);
        return new JsonResponse($json, Response::HTTP_OK, [], true);
    }

    #[Route('/api/test-questions/{testQuestionId}', name: "get_test_question", requirements: ['testQuestionId' => '\d+'], methods: ['GET'])]
    public function getTestQuestionById(int $testQuestionId, TestQuestionService $testQuestionService, SerializerInterface $serializer): Response
    {
        $testQuestion = $testQuestionService->getTestQuestionById($testQuestionId);
        if ($testQuestion === null) {
            return new JsonResponse(['message' => 'No testQuestion found'], Response::HTTP_NOT_FOUND);
        }
        $json = $serializer->serialize($testQuestion, 'json', ['groups' => ['testQuestion:read', 'answerOption:read']]);
        return new JsonResponse($json, Response::HTTP_OK, [], true);
    }

    #[Route('/api/test-questions-correct', name: "admin_get_all_test_questions_correct", methods: ['GET'])]
    #[IsGranted('ROLE_LEAD')]
    public function getAllTestQuestionsWithCorrect(#[CurrentUser] $currentUser, Request $request, SkillService $skillService, TestQuestionService $testQuestionService, SerializerInterface $serializer): Response
    {
        if (in_array('ROLE_LEAD', $currentUser->getRoles())) {
            $currentUserDepartment = $currentUser->getDepartment();
            if ($currentUserDepartment === null) {
                return new JsonResponse(['message' => 'You must have department to continue'], Response::HTTP_BAD_REQUEST);
            }
            $skills = $skillService->getSkillsByDepartment($currentUserDepartment, $request)['items'];
            $testQuestions = $testQuestionService->getAllTestQuestionsBySkills($skills, $request);
        } else {
            $testQuestions = $testQuestionService->getAllActiveTestQuestions($request);
        }
        $json = $serializer->serialize($testQuestions, 'json', ['groups' => ['testQuestion:read', 'answerOption:read', 'adminAnswerOption:read']]);
        return new JsonResponse($json, Response::HTTP_OK, [], true);
    }

    #[Route('/api/test-questions-correct/{testQuestionId}', name: "admin_get_test_question", requirements: ['testQuestionId' => '\d+'], methods: ['GET'])]
    #[IsGranted('ROLE_LEAD')]
    public function getTestQuestionByIdWithCorrect(#[CurrentUser] $currentUser, Request $request, SkillService $skillService, int $testQuestionId, TestQuestionService $testQuestionService, AnswerOptionService $answerOptionService, SerializerInterface $serializer): Response
    {
        $testQuestion = $testQuestionService->getTestQuestionById($testQuestionId);
        if ($testQuestion === null) {
            return new JsonResponse(['message' => 'No testQuestion found'], Response::HTTP_NOT_FOUND);
        }

        if (in_array('ROLE_LEAD', $currentUser->getRoles())) {
            $currentUserDepartment = $currentUser->getDepartment();
            if ($currentUserDepartment === null) {
                return new JsonResponse(['message' => 'You must have department to continue'], Response::HTTP_BAD_REQUEST);
            }
            $skills = $skillService->getSkillsByDepartment($currentUserDepartment, $request)['items'];
            $testQuestions = $testQuestionService->getAllTestQuestionsBySkills($skills, $request)['items'];
            if (!in_array($testQuestion, $testQuestions)) {
                return new JsonResponse(['message' => 'You are not authorized for this action.'], Response::HTTP_NOT_FOUND);
            }
        }
        $json = $serializer->serialize($testQuestion, 'json', ['groups' => ['testQuestion:read', 'answerOption:read', 'adminAnswerOption:read']]);
        return new JsonResponse($json, Response::HTTP_OK, [], true);
    }

    #[Route('/api/test-questions/create', name: 'create_test_question', methods: ['POST'])]
    #[IsGranted('ROLE_LEAD')]
    public function createTestQuestion(#[CurrentUser] $currentUser, Request $request, SkillService $skillService, TestQuestionService $testQuestionService, CreateTestQuestionUseCase $createTestQuestionUseCase, SerializerInterface $serializer): Response
    {
        $data = json_decode($request->getContent(), true);
        if (json_last_error() !== JSON_ERROR_NONE) {
            return new JsonResponse(['message' => 'Invalid JSON'], Response::HTTP_BAD_REQUEST);
        }
        if (!isset($data['text']) || empty(trim(($data['text'])))) {
            return new JsonResponse(['message' => 'TestQuestion text is required'], Response::HTTP_BAD_REQUEST);
        }
        if (!isset($data['type']) || empty(trim($data['type'])) || (trim($data['type']) != TestQuestionType::RADIO_BUTTON->value && trim($data['type']) != TestQuestionType::CHECKBOX->value && trim($data['type']) != TestQuestionType::INPUT->value)) {
            return new JsonResponse(["message" => "TestQuestion type is required"], Response::HTTP_BAD_REQUEST);
        }
        if (!isset($data['count_rights']) || empty(trim(($data['count_rights'])))) {
            return new JsonResponse(['message' => 'TestQuestion right_answers_count is required'], Response::HTTP_BAD_REQUEST);
        }
        if (!isset($data['skill_id']) || empty(trim(($data['skill_id'])))) {
            return new JsonResponse(['message' => 'TestQuestion skill_id is required'], Response::HTTP_BAD_REQUEST);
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
            $command = new CreateTestQuestionCommand(
                text: trim($data['text']),
                hint: trim($data['hint']) ?? null,
                count_rights: trim($data['count_rights']),
                type: trim($data['type']),
                image: $data['image'] ?? null,
                skill_id: (int)trim($data['skill_id']),
                answerOptionsDryData: $data['answer_options']
            );

            $createdTestQuestion = $createTestQuestionUseCase->execute($command);
        } catch (\Exception $exception) {
            return new JsonResponse(["message" => $exception->getMessage()], Response::HTTP_BAD_REQUEST);
        }
        $json = $serializer->serialize($createdTestQuestion, 'json', ['groups' => ['testQuestion:read', "answerOption:read"]]);
        return new JsonResponse($json, Response::HTTP_CREATED, [], true);
    }

    #[Route('/api/test-questions/update/{testQuestionId}', name: 'update_test_question', requirements: ['testQuestionId' => '\d+'], methods: ['PUT'])]
    #[IsGranted('ROLE_LEAD')]
    public function updateTestQuestion(#[CurrentUser] $currentUser, SkillService $skillService, int $testQuestionId, Request $request, TestQuestionService $testQuestionService, SerializerInterface $serializer): Response
    {
        $testQuestion = $testQuestionService->getTestQuestionById($testQuestionId);
        if ($testQuestion === null) {
            return new JsonResponse(['message' => 'No testQuestion found'], Response::HTTP_NOT_FOUND);
        }

        if (in_array('ROLE_LEAD', $currentUser->getRoles())) {
            $currentUserDepartment = $currentUser->getDepartment();
            if ($currentUserDepartment === null) {
                return new JsonResponse(['message' => 'You must have department to continue'], Response::HTTP_BAD_REQUEST);
            }
            $skills = $skillService->getSkillsByDepartment($currentUserDepartment, $request)['items'];
            $testQuestions = $testQuestionService->getAllTestQuestionsBySkills($skills, $request)['items'];
            if (!in_array($testQuestion, $testQuestions)) {
                return new JsonResponse(['message' => 'You are not authorized for this action.'], Response::HTTP_NOT_FOUND);
            }
        }

        try {
            $data = json_decode($request->getContent(), true);
            if (json_last_error() !== JSON_ERROR_NONE) {
                return new JsonResponse(['message' => 'Invalid JSON'], Response::HTTP_BAD_REQUEST);
            }
            $testQuestion = $testQuestionService->updateTestQuestion($testQuestion, $data);
        } catch (\Exception $e) {
            return new JsonResponse(["message" => $e->getMessage()], Response::HTTP_BAD_REQUEST);
        }
        $json = $serializer->serialize($testQuestion, 'json', ['groups' => ['testQuestion:read', "answerOption:read"]]);
        return new JsonResponse($json, Response::HTTP_OK, [], true);
    }

    #[Route('/api/test-questions/delete/{testQuestionId}', name: 'delete_test_question', requirements: ['testQuestionId' => '\d+'], methods: ['DELETE'])]
    #[IsGranted('ROLE_LEAD')]
    public function deleteTestQuestion(#[CurrentUser] $currentUser, SkillService $skillService, Request $request, int $testQuestionId, TestQuestionService $testQuestionService, SerializerInterface $serializer): Response
    {
        $testQuestion = $testQuestionService->getTestQuestionById($testQuestionId);
        if ($testQuestion === null) {
            return new JsonResponse(['message' => 'No testQuestion found'], Response::HTTP_NOT_FOUND);
        }

        if (in_array('ROLE_LEAD', $currentUser->getRoles())) {
            $currentUserDepartment = $currentUser->getDepartment();
            if ($currentUserDepartment === null) {
                return new JsonResponse(['message' => 'You must have department to continue'], Response::HTTP_BAD_REQUEST);
            }
            $skills = $skillService->getSkillsByDepartment($currentUserDepartment, $request)['items'];
            $testQuestions = $testQuestionService->getAllTestQuestionsBySkills($skills, $request)['items'];
            if (!in_array($testQuestion, $testQuestions)) {
                return new JsonResponse(['message' => 'You are not authorized for this action.'], Response::HTTP_NOT_FOUND);
            }
        }

        $testQuestionService->makeInactive($testQuestion);
        return new JsonResponse(["message" => "TestQuestion successfully deleted"], Response::HTTP_OK);
    }

    #[Route('/api/test-questions/random/{skillId}', name: 'get_random_questions', requirements: ['skillId' => '\d+'], methods: ['GET'])]
    #[IsGranted('ROLE_LEAD')]
    public function getRandomQuestions(int $skillId, #[CurrentUser] $currentUser, SkillService $skillService, Request $request, TestQuestionService $testQuestionService, SerializerInterface $serializer): Response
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
        try {
            $testQuestions = $testQuestionService->getRandomQuestions($skillId);
        } catch (\DomainException $exception) {
            return new JsonResponse(["message" => $exception->getMessage()], Response::HTTP_NOT_FOUND);
        }
        $json = $serializer->serialize($testQuestions, 'json', ['groups' => ['testQuestion:read', "answerOption:read", "adminAnswerOption:read"]]);
        return new JsonResponse($json, Response::HTTP_OK, [], true);
    }
}
