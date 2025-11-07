<?php

namespace App\EventListener;

use App\Entity\ExerciseRun;
use App\Event\NewExerciseScoreCalculatedEvent;
use App\Event\NewUserSkillScoreCalculatedEvent;
use App\Service\ExerciseRunService;
use App\Service\ExerciseService;
use App\Service\UserSkillScoreService;
use Symfony\Contracts\EventDispatcher\EventDispatcherInterface;

class NewExerciseScoreCalculatedEventListener
{
    private UserSkillScoreService $userSkillScoreService;
    private ExerciseService $exerciseService;
    private ExerciseRunService $exerciseRunService;
    private EventDispatcherInterface $eventDispatcher;
    public function __construct(UserSkillScoreService $userSkillScoreService, ExerciseService $exerciseService,  ExerciseRunService $exerciseRunService, EventDispatcherInterface $eventDispatcher)
    {
        $this->userSkillScoreService = $userSkillScoreService;
        $this->exerciseService = $exerciseService;
        $this->exerciseRunService = $exerciseRunService;
        $this->eventDispatcher = $eventDispatcher;
    }
    public function onNewExerciseScoreCalculated(NewExerciseScoreCalculatedEvent $event): void
    {
        $exerciseRun = $event->getExerciseRun();
        $userSkillScore = $event->getUserSkillScore();
        $skill = $userSkillScore->getSkill();
        $skillExercises = $this->exerciseService->getExercisesBySkillId($skill->getId());
        $user = $exerciseRun->getEmployee();

        $maxSum = 0;
        $scoreSum = 0;
        foreach ($skillExercises as $skillExercise) {
            $maxSum += $skillExercise->getMaxScore();
            $allExerciseRunsForUserAndExercise = $this->exerciseRunService->getCompletedExerciseRunsByUserAndExercise($user, $skillExercise);
            $latestCompletedRunForExercise = array_reduce($allExerciseRunsForUserAndExercise, function (?ExerciseRun $carry, ExerciseRun $item) {
                if (!$carry) {
                    return $item;
                }

                return $item->getEndedAt() > $carry->getEndedAt() ? $item : $carry;
            }, null);
            if ($latestCompletedRunForExercise) {
                $scoreSum += $latestCompletedRunForExercise->getScore();
            }
        }

        $newScore = round($scoreSum / $maxSum * 10, 1);
        $data = ['score' => $newScore];
        $this->userSkillScoreService->updateUserSkillScore($userSkillScore, $data);

        $event = new NewUserSkillScoreCalculatedEvent($user, $skill->getCompetency(), false);
        $this->eventDispatcher->dispatch($event, $event::NAME);
    }
}
