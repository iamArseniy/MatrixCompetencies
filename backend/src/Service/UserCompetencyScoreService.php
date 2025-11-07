<?php

namespace App\Service;

use App\Entity\Competency;
use App\Entity\User;
use App\Entity\UserCompetencyScore;
use App\Repository\UserCompetencyScoreRepository;

class UserCompetencyScoreService
{
    private UserCompetencyScoreRepository $userCompetencyScoreRepository;

    public function __construct(UserCompetencyScoreRepository $userCompetencyScoreRepository)
    {
        $this->userCompetencyScoreRepository = $userCompetencyScoreRepository;
    }

    public function createUserCompetencyScore(
        User $user,
        Competency $competency,
        ?float $score           = null,
        ?float $leadMarkAverage = null,
    ): UserCompetencyScore
    {
        $userCompetencyScore = new UserCompetencyScore();
        $userCompetencyScore->setEmployee($user)
            ->setCompetency($competency)
            ->setScore($score)
            ->setLeadMarkAverage($leadMarkAverage)
        ;

        $this->userCompetencyScoreRepository->save($userCompetencyScore);
        return $userCompetencyScore;
    }

    public function updateUserCompetencyScore(UserCompetencyScore $userCompetencyScore, array $data): UserCompetencyScore
    {
        if (isset($data['score']) && !empty(trim($data['score']))) {
            $oldScore = $userCompetencyScore->getScore();
            if ($oldScore !== null) {
                if ($oldScore < $data['score']) {
                    $userCompetencyScore->setDynamics(true);
                } elseif ($oldScore > $data['score']) {
                    $userCompetencyScore->setDynamics(false);
                } elseif ($oldScore == $data['score']) {
                    $userCompetencyScore->setDynamics(null);
                }
            } else {
                $userCompetencyScore->setDynamics(null);
            }
            $userCompetencyScore->setScore((float)$data['score']);
        }

        if (isset($data['leadMarkAverage']) && !empty(trim($data['leadMarkAverage']))) {
            $oldLeadMarkAverage = $userCompetencyScore->getLeadMarkAverage();
            if ($oldLeadMarkAverage !== null) {
                if ($oldLeadMarkAverage < $data['leadMarkAverage']) {
                    $userCompetencyScore->setManualDynamics(true);
                } elseif ($oldLeadMarkAverage > $data['leadMarkAverage']) {
                    $userCompetencyScore->setManualDynamics(false);
                } elseif ($oldLeadMarkAverage == $data['leadMarkAverage']) {
                    $userCompetencyScore->setManualDynamics(null);
                }
            } else {
                $userCompetencyScore->setManualDynamics(null);
            }
            $userCompetencyScore->setLeadMarkAverage((float)$data['leadMarkAverage']);
        }

        $this->userCompetencyScoreRepository->update();
        return $userCompetencyScore;
    }

    public function deleteUserCompetencyScore(UserCompetencyScore $userCompetencyScore): void
    {
        $this->userCompetencyScoreRepository->delete($userCompetencyScore);
    }

    public function getAllByCompetency(Competency $competency): array
    {
        return $this->userCompetencyScoreRepository->findBy(['competency' => $competency]);
    }

    public function getUserCompetencyScoreByUserAndCompetency(User $user, Competency $competency): ?UserCompetencyScore
    {
        return $this->userCompetencyScoreRepository->findOneBy(['employee' => $user, 'competency' => $competency]);
    }

    public function getCurrentUserCompetencyScores(User $user): array
    {
        return $this->userCompetencyScoreRepository->findBy(['employee' => $user]);
    }
}
