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
 * @extends ServiceEntityRepository<UserSkillScore>
 */
class UserSkillScoreRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, UserSkillScore::class);
    }

    public function save(UserSkillScore $userSkillScore): void
    {
        $this->getEntityManager()->persist($userSkillScore);
        $this->getEntityManager()->flush();
    }

    public function update(UserSkillScore $userSkillScore): void
    {
        $this->getEntityManager()->flush();
    }

    public function delete(UserSkillScore $userSkillScore): void
    {
        $this->getEntityManager()->remove($userSkillScore);
        $this->getEntityManager()->flush();
    }

    public function createBaseQueryBuilder(string $alias = 'u'): QueryBuilder
    {
        return $this->createQueryBuilder($alias);
    }

    public function createForUserQB(User $user, string $alias = 'u'): QueryBuilder
    {
        return $this->createBaseQueryBuilder($alias)
            ->andWhere("$alias.employee = :user")
            ->setParameter('user', $user);
    }

    public function createForSkillQB(Skill $skill, string $alias = 'u'): QueryBuilder
    {
        return $this->createBaseQueryBuilder($alias)
            ->andWhere("$alias.skill = :skill")
            ->setParameter('skill', $skill);
    }

    public function findOneByUserAndSkill(User $user, Skill $skill): ?UserSkillScore
    {
        return $this->findOneBy(['employee' => $user, 'skill' => $skill]);
    }

    public function findAllByUser(User $user): array
    {
        return $this->findBy(['employee' => $user]);
    }

    public function findBySkill(Skill $skill): array
    {
        return $this->findBy(['skill' => $skill]);
    }

    public function findAllUniqueSkills(): array
    {
        return $this->createBaseQueryBuilder('u')
            ->select('DISTINCT u.skill')
            ->getQuery()
            ->getResult();
    }

    public function getAverageScoreBySkill(Skill $skill): ?float
    {
        $avg = $this->createForSkillQB($skill, 'u')
            ->select('AVG(u.score)')
            ->getQuery()
            ->getSingleScalarResult();

        return $avg !== null ? (float)$avg : null;
    }

    public function getAverageUserMarkByEmployee(User $user): ?float
    {
        $avg = $this->createForUserQB($user, 'u')
            ->select('AVG(u.userMark)')
            ->getQuery()
            ->getSingleScalarResult();

        return $avg !== null ? (float)$avg : null;
    }

    public function createPendingUserMarkQB(): QueryBuilder
    {
        return $this->createQueryBuilder('s')
            ->andWhere("s.isUserMarkAccepted = false")
            ->andWhere("s.userMark IS NOT NULL")
            ->addSelect('employee')
            ->leftJoin("s.employee", 'employee');
    }

    public function findByUserAndCompetency(User $user, Competency $competency): array
    {
        return $this->createQueryBuilder('u')
            ->join('u.skill', 's')
            ->andWhere('u.employee = :user')
            ->andWhere('s.competency = :competency')
            ->setParameter('user', $user)
            ->setParameter('competency', $competency)
            ->getQuery()
            ->getResult();
    }
}
