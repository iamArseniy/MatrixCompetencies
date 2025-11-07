<?php

namespace App\Repository;

use App\Entity\UserCompetencyScore;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<UserCompetencyScore>
 */
class UserCompetencyScoreRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, UserCompetencyScore::class);
    }

    public function save(UserCompetencyScore $userCompetencyScore): void
    {
        $this->getEntityManager()->persist($userCompetencyScore);
        $this->getEntityManager()->flush();
    }

    public function update(): void
    {
        $this->getEntityManager()->flush();
    }

    public function delete(UserCompetencyScore $userCompetencyScore): void
    {
        $this->getEntityManager()->remove($userCompetencyScore);
        $this->getEntityManager()->flush();
    }
}
