<?php

namespace App\EventListener;

use App\Entity\UserCompetencyScore;
use App\Event\NewUserSkillScoreCalculatedEvent;
use App\Service\UserCompetencyScoreService;
use App\Service\UserSkillScoreService;

class NewUserSkillScoreCalculatedEventListener
{
    private UserSkillScoreService $userSkillScoreService;
    private UserCompetencyScoreService $userCompetencyScoreService;

    public function __construct(UserSkillScoreService $userSkillScoreService,  UserCompetencyScoreService $userCompetencyScoreService)
    {
        $this->userSkillScoreService = $userSkillScoreService;
        $this->userCompetencyScoreService = $userCompetencyScoreService;
    }

    public function onNewUserSkillScoreCalculated(NewUserSkillScoreCalculatedEvent $event)
    {
        $competency = $event->getCompetency();
        $user = $event->getUser();
        $userCompetencyScore = $this->userCompetencyScoreService->getUserCompetencyScoreByUserAndCompetency($user, $competency);
        if ($userCompetencyScore === null) {
            $userCompetencyScore = $this->userCompetencyScoreService->createUserCompetencyScore($user, $competency);
        }
        $competencyUserSkillScores = $this->userSkillScoreService->getAllByUserAndCompetency($user, $competency);

        $count = 0;
        $skillScoreSum = 0;
        $skillLeadMarkSum = 0;
        foreach ($competencyUserSkillScores as $competencyUserSkillScore) {
            $count += 1;
            $skillScoreSum += $competencyUserSkillScore->getScore();
            $skillLeadMarkSum += $competencyUserSkillScore->getLeadMark();
        }

        $data = [];
        $data['score'] = round($skillScoreSum/$count, 1);
        if ($event->isForManual()) {
            $data['leadMarkAverage'] = round($skillLeadMarkSum/$count, 1);
        } else {
            $data['score'] = round($skillScoreSum/$count, 1);
        }


        $this->userCompetencyScoreService->updateUserCompetencyScore($userCompetencyScore, $data);
    }

}
