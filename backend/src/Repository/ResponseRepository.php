<?php

namespace App\Repository;

use App\Entity\Response;
use App\Entity\TestQuestion;
use App\Entity\User;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\ORM\QueryBuilder;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Response>
 */
class ResponseRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Response::class);
    }

    public function save(Response $response): void
    {
        $this->getEntityManager()->persist($response);
        $this->getEntityManager()->flush();
    }

    public function delete(Response $response): void
    {
        $this->getEntityManager()->remove($response);
        $this->getEntityManager()->flush();
    }

    public function update(Response $response): void
    {
        $this->getEntityManager()->flush();
    }

    public function createResponseQueryBuilder(): QueryBuilder
    {
        return $this->createQueryBuilder('response');
    }

    public function findByTestQuestionForUser(User $user, TestQuestion $testQuestion): array
    {
        return $this->createQueryBuilder('r')
            ->innerJoin('r.exercise_run', 'er')
            ->andWhere('r.testQuestion = :question')
            ->andWhere('er.user = :user')
            ->setParameter('question', $testQuestion)
            ->setParameter('user',     $user)
            ->orderBy('r.updatedAt', 'DESC')
            ->getQuery()
            ->getResult();
    }
}
