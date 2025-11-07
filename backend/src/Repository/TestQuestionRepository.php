<?php

namespace App\Repository;

use App\Entity\TestQuestion;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\ORM\QueryBuilder;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<TestQuestion>
 */
class TestQuestionRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, TestQuestion::class);
    }

    public function save(TestQuestion $testQuestion): void
    {
        $this->getEntityManager()->persist($testQuestion);
        $this->getEntityManager()->flush();
    }

    public function delete(TestQuestion $testQuestion): void
    {
        $this->getEntityManager()->remove($testQuestion);
        $this->getEntityManager()->flush();
    }

    public function update(TestQuestion $testQuestion): void
    {
        $this->getEntityManager()->flush();
    }
    public function createActiveTestQuestionQueryBuilder(): QueryBuilder
    {
        return $this->createQueryBuilder('testQuestion')
            ->andWhere('testQuestion.isActive = true');
    }

    public function createActiveTestQuestionBySkillsQueryBuilder(array $skills): QueryBuilder
    {
        if (empty($skills)) {
            return $this->createQueryBuilder('testQuestion')
                ->where('0 = 1');
        }

        return $this->createQueryBuilder('testQuestion')
            ->andWhere('testQuestion.isActive = true')
            ->andWhere('testQuestion.skill IN (:skills)')
            ->setParameter('skills', $skills);
    }

}
