<?php

namespace App\Repository;

use App\Entity\TaskQuestion;
use App\Entity\TaskResponse;
use App\Entity\User;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\ORM\QueryBuilder;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<TaskResponse>
 */
class TaskResponseRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, TaskResponse::class);
    }

    public function save(TaskResponse $taskResponse): void
    {
        $this->getEntityManager()->persist($taskResponse);
        $this->getEntityManager()->flush();
    }

    public function delete(TaskResponse $taskResponse): void
    {
        $this->getEntityManager()->remove($taskResponse);
        $this->getEntityManager()->flush();
    }

    public function update(TaskResponse $taskResponse): void
    {
        $this->getEntityManager()->flush();
    }

    public function createResponseQueryBuilder(): QueryBuilder
    {
        return $this->createQueryBuilder('taskResponse');
    }

    public function findByTaskQuestionForUser(User $user, TaskQuestion $taskQuestion): array
    {
        return $this->createQueryBuilder('tr')
            ->innerJoin('tr.exerciseRun', 'er')
            ->andWhere('tr.taskQuestion = :question')
            ->andWhere('er.user = :user')
            ->setParameter('question', $taskQuestion)
            ->setParameter('user',     $user)
            ->orderBy('tr.updatedAt', 'DESC')
            ->getQuery()
            ->getResult();
    }

}
