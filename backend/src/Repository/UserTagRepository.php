<?php

namespace App\Repository;

use App\Entity\UserTag;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<UserTag>
 */
class UserTagRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, UserTag::class);
    }

    public function save(UserTag $userTag): void
    {
        $this->getEntityManager()->persist($userTag);
        $this->getEntityManager()->flush();
    }

    public function delete(UserTag $userTag): void
    {
        $this->getEntityManager()->remove($userTag);
        $this->getEntityManager()->flush();
    }

    public function findByUserIdAndTagId(int $userId, int $tagId): ?UserTag
    {
        return $this->findOneBy(['employee' => $userId, 'tag' => $tagId]);
    }

    public function update(UserTag $userTag): void
    {
        $this->getEntityManager()->flush();
    }
}
