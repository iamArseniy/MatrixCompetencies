<?php

namespace App\Controller;

use App\Service\MatrixService;
use App\Service\UserService;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpFoundation\ResponseHeaderBag;
use Symfony\Component\Security\Http\Attribute\CurrentUser;
use Symfony\Component\Security\Http\Attribute\IsGranted;
use Symfony\Component\Serializer\SerializerInterface;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\Routing\Attribute\Route;

class MatrixController extends AbstractController
{
    #[Route('/api/matrix/department', name: 'get_matrix_for_department', methods: ['POST'])]
    #[IsGranted('ROLE_LEAD')]
    public function getMatrixForDepartments(#[CurrentUser] $currentUser, Request $request, MatrixService $matrixService, SerializerInterface $serializer): Response
    {
        $requestData = json_decode($request->getContent(), true);
        if (json_last_error() !== JSON_ERROR_NONE) {
            return new JsonResponse(['message' => 'Invalid JSON'], Response::HTTP_BAD_REQUEST);
        }

        if (in_array('ROLE_LEAD', $currentUser->getRoles())) {
            $currentUserDepartment = $currentUser->getDepartment();
            if ($currentUserDepartment === null) {
                return new JsonResponse(['message' => 'You are not authorized for this action.'], Response::HTTP_FORBIDDEN);
            }
            $depts = array_keys($requestData);
            foreach ($depts as $departmentId) {
                if ($currentUserDepartment->getId() !== $departmentId) {
                    return new JsonResponse(['message' => 'You are not authorized for this action.'], Response::HTTP_FORBIDDEN);
                }
            }
        }

        $responses = $matrixService->getMatrixForDepartmentsByIds($requestData);
        $json = $serializer->serialize($responses, 'json');
        return new JsonResponse($json, Response::HTTP_OK, [], true);

    }

    #[Route('/api/matrix/export', methods: ['POST'])]
    #[IsGranted('ROLE_LEAD')]
    public function exportMatrix(#[CurrentUser] $currentUser, Request $request, MatrixService $matrixService): Response
    {
        $requestData = json_decode($request->getContent(), true);
        if (json_last_error() !== JSON_ERROR_NONE) {
            return new JsonResponse(['message' => 'Invalid JSON'], Response::HTTP_BAD_REQUEST);
        }

        if (in_array('ROLE_LEAD', $currentUser->getRoles())) {
            $currentUserDepartment = $currentUser->getDepartment();
            if ($currentUserDepartment === null) {
                return new JsonResponse(['message' => 'You are not authorized for this action.'], Response::HTTP_FORBIDDEN);
            }
            $depts = array_keys($requestData);
            foreach ($depts as $departmentId) {
                if ($currentUserDepartment->getId() !== $departmentId) {
                    return new JsonResponse(['message' => 'You are not authorized for this action.'], Response::HTTP_FORBIDDEN);
                }
            }
        }

        $spreadsheetPath = sys_get_temp_dir() . "/matrix-departments.xlsx";
        $matrixService->exportMatrixToExcel($requestData, $spreadsheetPath);

        return $this->file($spreadsheetPath, "matrix-departments.xlsx", ResponseHeaderBag::DISPOSITION_ATTACHMENT);
    }

    #[Route('api/user-report/{userId}/export', name: 'report', methods: ['GET'])]
    #[IsGranted('ROLE_LEAD')]
    public function userReport(#[CurrentUser] $currentUser, int $userId, UserService $userService, MatrixService $matrixService): Response
    {
        $user = $userService->getUserById($userId);
        if ($user === null) {
            return new JsonResponse(['message' => 'User not found'], Response::HTTP_NOT_FOUND);
        }

        if (in_array('ROLE_LEAD', $currentUser->getRoles())) {
            if (!$userService->isUserInSameDepartment($currentUser->getId(), $userId)) {
                return new JsonResponse(['message' => 'You are not authorized for this action.'], Response::HTTP_FORBIDDEN);
            }
        }

        $spreadsheetPath = sys_get_temp_dir() . "/user-report.xlsx";
        $matrixService->exportUserReportToExcel($user, $spreadsheetPath);
        return $this->file($spreadsheetPath, "user-report.xlsx", ResponseHeaderBag::DISPOSITION_ATTACHMENT);
    }

    #[Route('api/user-report/export-current-user', name: 'report_current_user', methods: ['GET'])]
    public function currentUserReport(#[CurrentUser] $user, MatrixService $matrixService): Response
    {
        if ($user === null) {
            return new JsonResponse(['message' => 'User not found'], Response::HTTP_NOT_FOUND);
        }
        $spreadsheetPath = sys_get_temp_dir() . "/user-report.xlsx";
        $matrixService->exportUserReportToExcel($user, $spreadsheetPath);
        return $this->file($spreadsheetPath, "user-report.xlsx", ResponseHeaderBag::DISPOSITION_ATTACHMENT);
    }
}
