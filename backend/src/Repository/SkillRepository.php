<?php

namespace App\Repository;

use App\Entity\Competency;
use App\Entity\Skill;
use App\Entity\User;
use App\Entity\UserSkillScore;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\ORM\QueryBuilder;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Skill>
 */
class SkillRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Skill::class);
    }

    public function save(Skill $skill): void
    {
        $this->getEntityManager()->persist($skill);
        $this->getEntityManager()->flush();
    }

    public function delete(Skill $skill): void
    {
        $this->getEntityManager()->remove($skill);
        $this->getEntityManager()->flush();
    }

    public function update(Skill $skill): void
    {
        $this->getEntityManager()->flush();
    }

    public function createActiveSkillQueryBuilder(): QueryBuilder
    {
        return $this->createQueryBuilder('s')
            ->andWhere('s.isActive = true');
    }

    public function findByUserAndCompetencyForMatrix(User $user, Competency $competency): array
    {
        $rows = $this->createQueryBuilder('s')
            ->select(
                's.id', 's.name',
                'u.id AS score_id',
                'u.score', 'u.userMark', 'u.leadMark', 'u.leadMarkComment', 'u.isUserMarkAccepted',
                'u.dynamics', 'u.manualDynamics'
            )
            ->leftJoin(UserSkillScore::class, 'u', 'WITH', 'u.skill = s.id AND u.employee = :user')
            ->andWhere('s.competency = :competency')
            ->setParameter('user', $user)
            ->setParameter('competency', $competency)
            ->getQuery()
            ->getScalarResult();

        return array_map(fn($row) => [
            'skill' => ['id' => $row['id'], 'name' => $row['name']],
            'score' => $row['score_id'] ? [
                'id' => $row['score_id'],
                'score' => $row['score'],
                'user_mark' => $row['userMark'],
                'lead_mark' => $row['leadMark'],
                'lead_mark_comment' => $row['leadMarkComment'],
                'is_user_mark_accepted' => $row['isUserMarkAccepted'],
                'dynamics' => $row['dynamics'],
                'manual_dynamics' => $row['manualDynamics'],
            ] : null,
        ], $rows);
    }
    public function findByUserAndCompetency(User $user, Competency $competency): array
    {
        $rows = $this->createQueryBuilder('s')
            ->select(
                's.id', 's.name',
                'u.id AS score_id',
                'u.score', 'u.userMark', 'u.leadMark', 'u.leadMarkComment', 'u.isUserMarkAccepted'
            )
            ->leftJoin(UserSkillScore::class, 'u', 'WITH', 'u.skill = s.id AND u.employee = :user')
            ->andWhere('s.competency = :competency')
            ->setParameter('user', $user)
            ->setParameter('competency', $competency)
            ->getQuery()
            ->getScalarResult();

        return array_map(fn($row) => [
            'skill' => ['id' => $row['id'], 'name' => $row['name']],
            'score' => $row['score_id'] ? [
                'id' => $row['score_id'],
                'score' => $row['score'],
                'user_mark' => $row['userMark'],
                'lead_mark' => $row['leadMark'],
                'lead_mark_comment' => $row['leadMarkComment'],
                'is_user_mark_accepted' => $row['isUserMarkAccepted'],
            ] :
                ['id' => null,
                    'score' => null,
                    'user_mark' => null,
                    'lead_mark' => null,
                    'lead_mark_comment' => null,
                    'is_user_mark_accepted' => null
                ],
        ], $rows);
    }
    public function createSkillsByCompetencyQueryBuilder(int $competencyId): QueryBuilder
    {
        return $this->createQueryBuilder('s')
            ->where('s.competency = :competencyId')
            ->andWhere('s.isActive = true')
            ->setParameter('competencyId', $competencyId);
    }
    public function createSkillsByCompetencyArrayQueryBuilder(array $competencyIds): QueryBuilder
    {
        if (empty($competencyIds)) {
            return $this->createQueryBuilder('s')->where('0 = 1');
        }

        return $this->createQueryBuilder('s')
            ->where('s.competency IN (:competencyIds)')
            ->andWhere('s.isActive = true')
            ->setParameter('competencyIds', $competencyIds);
    }
}
