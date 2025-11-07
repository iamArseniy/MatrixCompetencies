<?php

namespace App\Controller;

use App\Entity\ExerciseRun;
use App\Entity\TestRunNotification;
use App\Service\ExerciseRunService;
use App\Service\TestRunNotificationService;
use App\Service\UserService;
use App\Util\FilterUtil;
use App\Util\PaginationUtil;
use App\Util\SortUtil;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\CurrentUser;
use Symfony\Component\Security\Http\Attribute\IsGranted;
use Symfony\Component\Serializer\SerializerInterface;
use Symfony\Component\HttpFoundation\JsonResponse;

class NotificationController extends AbstractController
{
    #[Route('/api/notifications', name: 'notifications', methods: ['GET'])]
    #[IsGranted('ROLE_LEAD')]
    public function getNotifications(
        #[CurrentUser] $currentUser,
        Request $request,
        PaginationUtil $paginationUtil,
        FilterUtil $filterUtil,
        SortUtil $sortUtil,
        SerializerInterface $serializer,
        TestRunNotificationService $testRunNotificationService
    ): JsonResponse {
        if (in_array('ROLE_LEAD', $currentUser->getRoles())) {
            $notificationsResult = $testRunNotificationService->getAllNotificationsPaginated(
                $request,
                $paginationUtil,
                $filterUtil,
                $sortUtil,
                $currentUser->getDepartment()
            );
        } else {
            $notificationsResult = $testRunNotificationService->getAllNotificationsPaginated(
                $request,
                $paginationUtil,
                $filterUtil,
                $sortUtil
            );
        }

        $notifications = $notificationsResult['items'];
        $meta = $notificationsResult['meta'];

        $data = [];

        foreach ($notifications as $notification) {
            $newData = $serializer->normalize($notification, null, ['groups' => ['notifications:read']]);

            if ($notification instanceof TestRunNotification) {
                $newData['endedAt'] = (new \DateTime($newData['endedAt']))->format('d-m-Y');
                $newData['exerciseName'] = $notification->getExerciseRun()->getExercise()->getName();
                $newData['exerciseType'] = $notification->getExerciseRun()->getExercise()->getType();
                $newData['skill'] = $notification->getExerciseRun()->getExercise()->getSkill();
                unset($newData['exerciseRun']['employee']);
                unset($newData['exerciseRun']['endedAt']);
            } elseif ($notification instanceof ExerciseRun) {
                $newData['endedAt'] = (new \DateTime($newData['endedAt']))->format('d-m-Y');
                $newData['exerciseName'] = $notification->getExercise()->getName();
                $newData['exerciseType'] = $notification->getExercise()->getType();
                $newData['skill'] = $notification->getExercise()->getSkill();
            }

            $data[] = $newData;
        }

        $responseData = [
            'items' => $data,
            'meta' => $meta
        ];

        $json = $serializer->serialize($responseData, 'json', ['groups' => ['notifications:read']]);
        return new JsonResponse($json, JsonResponse::HTTP_OK, [], true);
    }

    #[Route('/api/notifications/{notificationId}/check', name: 'notifications_check', requirements: ['notificationId' => '\d+'], methods: ['POST'])]
    #[IsGranted('ROLE_LEAD')]
    public function checkNotification(#[CurrentUser] $currentUser, int $notificationId, TestRunNotificationService $notificationService, UserService $userService): Response
    {
        $notification = $notificationService->getNotificationById($notificationId);
        $notificationUser = $notification->getExerciseRun()->getEmployee();
        if (in_array('ROLE_LEAD', $currentUser->getRoles()) && !$userService->isUserInSameDepartment($currentUser->getId(), $notificationUser->getId())) {
            return new JsonResponse(['message' => 'You are not authorized for this action.'], Response::HTTP_FORBIDDEN);
        }
        if ($notification === null) {
            return new JsonResponse(['message' => 'No notification found'], Response::HTTP_NOT_FOUND);
        }
        $notificationService->checkTestRunNotification($notification);
        return new JsonResponse(['message' => 'Notification successfully checked'], Response::HTTP_OK);
    }
}
