<?php

namespace App\Repository;

use App\Entity\Tag;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\ORM\QueryBuilder;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Tag>
 */
class TagRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Tag::class);
    }

    public function save(Tag $tag): void
    {
        $this->getEntityManager()->persist($tag);
        $this->getEntityManager()->flush();
    }

    public function delete(Tag $tag): void
    {
        $this->getEntityManager()->remove($tag);
        $this->getEntityManager()->flush();
    }

    public function update(): void
    {
        $this->getEntityManager()->flush();
    }

    public function findTagsByUserId(int $userId): array
    {
        return $this->createQueryBuilder('t')
            ->join('t.userTags', 'ut')
            ->where('ut.employee = :userId')
            ->andWhere('ut.isActive = :isActive')
            ->setParameter('userId', $userId)
            ->setParameter('isActive', true)
            ->getQuery()
            ->getResult();
    }

    public function existsByTagName(string $tagName): bool
    {
        return (bool) $this->createQueryBuilder('t')
            ->select('COUNT(t.id)')
            ->where('t.name = :tagName')
            ->setParameter('tagName', $tagName)
            ->getQuery()
            ->getSingleScalarResult();
    }

    public function createActiveTagsQueryBuilder(): QueryBuilder
    {
        return $this->createQueryBuilder('t')
            ->andWhere('t.isActive = true');
    }

}
