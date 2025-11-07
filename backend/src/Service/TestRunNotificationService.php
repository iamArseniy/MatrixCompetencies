<?php

namespace App\Service;

use App\Entity\Department;
use App\Entity\ExerciseRun;
use App\Entity\TestRunNotification;
use App\Entity\User;
use App\Repository\ExerciseRunRepository;
use App\Repository\TestRunNotificationRepository;
use App\Util\FilterUtil;
use App\Util\PaginationUtil;
use App\Util\SortUtil;
use Symfony\Component\HttpFoundation\Request;

class TestRunNotificationService
{
    private TestRunNotificationRepository $testRunNotificationRepository;
    private ExerciseRunRepository $exerciseRunRepository;

    public function __construct(TestRunNotificationRepository $testRunNotificationRepository,  ExerciseRunRepository $exerciseRunRepository)
    {
        $this->testRunNotificationRepository = $testRunNotificationRepository;
        $this->exerciseRunRepository = $exerciseRunRepository;
    }

    public function createTestRunNotification(User $user, ExerciseRun $exerciseRun): TestRunNotification
    {
        $testRunNotification = new TestRunNotification();
        $testRunNotification->setEmployee($user);
        $testRunNotification->setExerciseRun($exerciseRun);
        $testRunNotification->setChecked(false);
        $testRunNotification->setEndedAt(new \DateTimeImmutable());
        $this->testRunNotificationRepository->save($testRunNotification);
        return $testRunNotification;
    }

    public function checkTestRunNotification(TestRunNotification $testRunNotification): TestRunNotification
    {
        $updatedTestRunNotification = $this->testRunNotificationRepository->find($testRunNotification->getId());
        $updatedTestRunNotification->setChecked(true);
        $this->testRunNotificationRepository->update();
        return $updatedTestRunNotification;
    }

    public function getAllUncheckedWithinFiveDays(): array
    {
        return $this->testRunNotificationRepository->findAllUncheckedWithinFiveDays();
    }

    public function getNotificationById(int $notificationId): ?TestRunNotification
    {
        return $this->testRunNotificationRepository->findOneBy(['id' => $notificationId]);
    }

    public function getAllUncheckedWithinFiveDaysPaginated(
        Request $request,
        PaginationUtil $paginationUtil,
        FilterUtil $filterUtil,
        SortUtil $sortUtil
    ): array
    {
        $qb = $this->testRunNotificationRepository->findUncheckedWithinFiveDays();

        $filterUtil->filter($request, $qb, [
            'e.type'
        ]);

        $sortUtil->sort($request, $qb);

        return $paginationUtil->paginate($request, $qb);
    }

    public function getAllNotificationsPaginated(
        Request $request,
        PaginationUtil $paginationUtil,
        FilterUtil $filterUtil,
        SortUtil $sortUtil,
        ?Department $department = null
    ): array {
        if ($department !== null) {
            $testRunQb = $this->testRunNotificationRepository->findUncheckedWithinFiveDaysForLead($department);
            $exerciseRunQb = $this->exerciseRunRepository->findInReviewExerciseRunsForLead($department);
        } else {
            $testRunQb = $this->testRunNotificationRepository->findUncheckedWithinFiveDays();
            $exerciseRunQb = $this->exerciseRunRepository->findInReviewExerciseRuns();
        }

        $filterUtil->filter($request, $testRunQb, ['e.type']);
        $sortUtil->sort($request, $testRunQb);
        $testRunNotifications = $testRunQb->getQuery()->getResult();

        $filterUtil->filter($request, $exerciseRunQb, ['e.type']);
        $sortUtil->sort($request, $exerciseRunQb);
        $exerciseRunNotifications = $exerciseRunQb->getQuery()->getResult();

        $combinedNotifications = array_merge($testRunNotifications, $exerciseRunNotifications);

        return $paginationUtil->paginateArray($combinedNotifications, $request);
    }
}
