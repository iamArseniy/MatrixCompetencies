<?php

namespace App\Service;

use App\Entity\Competency;
use App\Entity\Skill;
use App\Entity\User;
use App\Entity\UserSkillScore;
use App\Repository\UserSkillScoreRepository;
use App\Util\FilterUtil;
use App\Util\PaginationUtil;
use App\Util\SearchUtil;
use App\Util\SortUtil;
use Symfony\Component\HttpFoundation\Request;

class UserSkillScoreService
{
    private UserSkillScoreRepository $userSkillScoreRepository;
    private PaginationUtil $paginationUtil;
    private SortUtil $sortUtil;
    private SearchUtil $searchUtil;
    private FilterUtil $filterUtil;

    public function __construct(
        UserSkillScoreRepository $userSkillScoreRepository,
        PaginationUtil           $paginationUtil,
        SortUtil                 $sortUtil,
        SearchUtil               $searchUtil,
        FilterUtil               $filterUtil
    ) {
        $this->userSkillScoreRepository  = $userSkillScoreRepository;
        $this->paginationUtil = $paginationUtil;
        $this->sortUtil       = $sortUtil;
        $this->searchUtil     = $searchUtil;
        $this->filterUtil     = $filterUtil;
    }

    public function createUserSkillScore(
        User    $user,
        Skill   $skill,
        ?float  $score           = null,
        ?float  $userMark        = null,
        ?float  $leadMark        = null,
        ?string $leadMarkComment = null,
        ?\DateTimeImmutable $userMarkSetAt = null
    ): UserSkillScore {
        if ($leadMarkComment !== null && trim($leadMarkComment) === '') {
            $leadMarkComment = null;
        }

        $userSkillScore = new UserSkillScore();
        $userSkillScore
            ->setEmployee($user)
            ->setSkill($skill)
            ->setScore($score)
            ->setUserMark($userMark)
            ->setLeadMark($leadMark)
            ->setLeadMarkComment($leadMarkComment)
            ->setUserMarkSetAt($userMarkSetAt)
        ;

        if ($userMark !== null) {
            $userSkillScore->setIsUserMarkAccepted(false);
        }

        $this->userSkillScoreRepository->save($userSkillScore);

        return $userSkillScore;
    }

    public function updateUserSkillScore(
        UserSkillScore $userSkillScore,
        array          $data
    ): UserSkillScore {
        if (isset($data['score']) && '' !== trim((string)$data['score'])) {
            $oldScore = $userSkillScore->getScore();
            if ($oldScore !== null) {
                if ($oldScore < $data['score']) {
                    $userSkillScore->setDynamics(true);
                } elseif ($oldScore > $data['score']) {
                    $userSkillScore->setDynamics(false);
                } elseif ($oldScore == $data['score']) {
                    $userSkillScore->setDynamics(null);
                }
            } else {
                $userSkillScore->setDynamics(null);
            }
            $userSkillScore->setScore((float)$data['score']);
        }

        if (isset($data['userMark']) && '' !== trim((string)$data['userMark'])) {
            $userSkillScore->setUserMark((float)$data['userMark']);
            $userSkillScore->setUserMarkSetAt(new \DateTimeImmutable());
        }

        if (isset($data['leadMark']) && '' !== trim((string)$data['leadMark'])) {
            $oldLeadMark = $userSkillScore->getLeadMark();
            if ($oldLeadMark !== null) {
                if ($oldLeadMark < $data['leadMark']) {
                    $userSkillScore->setManualDynamics(true);
                } elseif ($oldLeadMark > $data['leadMark']) {
                    $userSkillScore->setManualDynamics(false);
                } elseif ($oldLeadMark == $data['leadMark']) {
                    $userSkillScore->setManualDynamics(null);
                }
            } else {
                $userSkillScore->setManualDynamics(null);
            }
            $userSkillScore->setLeadMark((float)$data['leadMark']);
        }

        if (isset($data['leadMarkComment'])) {
            $raw = $data['leadMarkComment'];
            $userSkillScore->setLeadMarkComment(
                ($raw !== null && trim((string)$raw) === '')
                    ? null
                    : $raw
            );
        }

        if (array_key_exists('isUserMarkAccepted', $data)) {
            $userSkillScore->setIsUserMarkAccepted((bool)$data['isUserMarkAccepted']);
        }

        $this->userSkillScoreRepository->update($userSkillScore);

        return $userSkillScore;
    }

    public function deleteUserSkillScore(UserSkillScore $userSkillScore): void
    {
        $this->userSkillScoreRepository->delete($userSkillScore);
    }

    public function getById(int $id): ?UserSkillScore
    {
        return $this->userSkillScoreRepository->find($id);
    }

    public function getOneByUserAndSkill(User $user, Skill $skill): ?UserSkillScore
    {
        return $this->userSkillScoreRepository->findOneByUserAndSkill($user, $skill);
    }

    public function setUserMark(User $user, Skill $skill, float $userMark): UserSkillScore
    {
        $existing = $this->getOneByUserAndSkill($user, $skill);

        if ($existing) {
            $acceptedAt = $existing->getAcceptedAt();
            if ($acceptedAt !== null) {
                $daysSince = $acceptedAt->diff(new \DateTimeImmutable())->days;
                if ($daysSince < 90) {
                    throw new \DomainException("You can change your self-assessment no more than once every 90 days; left {$daysSince}/90");
                }
            }

            return $this->updateUserSkillScore($existing, [
                'userMark'           => $userMark,
                'isUserMarkAccepted' => false,
                'userMarkSetAt'      => new \DateTimeImmutable(),
            ]);
        }

        return $this->createUserSkillScore(
            $user,
            $skill,
            null,
            $userMark,
            null,
            null,
            new \DateTimeImmutable()
        );
    }

    public function setLeadMark(User $user, Skill $skill, float $leadMark, ?string $leadMarkComment = null): UserSkillScore
    {
        $existing = $this->getOneByUserAndSkill($user, $skill);

        if ($existing) {
            $updated = $this->updateUserSkillScore($existing, [
                'leadMark'           => $leadMark,
                'leadMarkComment'    => trim((string)$leadMarkComment) ?: null,
                'isUserMarkAccepted' => true,
            ]);
            $updated->setAcceptedAt(new \DateTimeImmutable());
            $this->userSkillScoreRepository->update($updated);
            return $updated;
        }

        $userSkillScore = $this->createUserSkillScore(
            $user,
            $skill,
            null,
            null,
            $leadMark,
            trim((string)$leadMarkComment) ?: null
        );
        $userSkillScore->setIsUserMarkAccepted(true)
            ->setAcceptedAt(new \DateTimeImmutable());
        $this->userSkillScoreRepository->update($userSkillScore);
        return $userSkillScore;
    }

    public function getAllUserSkillScores(Request $request): array
    {
        $qb = $this->userSkillScoreRepository->createBaseQueryBuilder('u');

        $this->filterUtil->filter($request, $qb, [
            'score', 'userMark', 'leadMark', 'isUserMarkAccepted',
        ]);

        $this->searchUtil->search($request, $qb, ['leadMarkComment']);
        $this->sortUtil->sort($request, $qb);

        return $this->paginationUtil->paginate($request, $qb);
    }

    public function getAllByUser(User $user): array
    {
        return $this->userSkillScoreRepository->findAllByUser($user);
    }

    public function getAllBySkill(Skill $skill): array
    {
        return $this->userSkillScoreRepository->findBySkill($skill);
    }

    public function getAllUniqueSkills(): array
    {
        return $this->userSkillScoreRepository->findAllUniqueSkills();
    }

    public function getAverageScoreBySkill(Skill $skill): ?float
    {
        return $this->userSkillScoreRepository->getAverageScoreBySkill($skill);
    }

    public function getAverageUserMarkByEmployee(User $user): ?float
    {
        return $this->userSkillScoreRepository->getAverageUserMarkByEmployee($user);
    }

    public function getAllPendingUserMarks(Request $request): array
    {
        $qb = $this->userSkillScoreRepository->createPendingUserMarkQB();

        return $this->paginationUtil->paginate($request, $qb);
    }

    public function getAllByUserAndCompetency(User $user, Competency $competency): array
    {
        return $this->userSkillScoreRepository->findByUserAndCompetency($user, $competency);
    }
}
