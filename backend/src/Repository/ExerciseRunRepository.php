<?php

namespace App\Repository;

use App\Entity\Department;
use App\Entity\Exercise;
use App\Entity\ExerciseRun;
use App\Enum\Status;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\ORM\QueryBuilder;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<ExerciseRun>
 */
class ExerciseRunRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, ExerciseRun::class);
    }

    public function save(ExerciseRun $exerciseRun): void
    {
        $this->getEntityManager()->persist($exerciseRun);
        $this->getEntityManager()->flush();
    }

    public function delete(ExerciseRun $exerciseRun): void
    {
        $this->getEntityManager()->remove($exerciseRun);
        $this->getEntityManager()->flush();
    }

    public function update(): void
    {
        $this->getEntityManager()->flush();
    }

    public function findInReviewExerciseRuns(): QueryBuilder
    {
        return $this->createQueryBuilder('er')
            ->leftJoin('er.exercise', 'e')
            ->where('er.status = :status')
            ->setParameter('status', Status::INREVIEW);
    }

    public function findInReviewExerciseRunsForLead(Department $department): QueryBuilder
    {
        return $this->createQueryBuilder('er')
            ->leftJoin('er.exercise', 'e')
            ->leftJoin('er.employee', 'u')
            ->where('er.status = :status')
            ->andWhere('u.department = :department')
            ->setParameter('status', Status::INREVIEW)
            ->setParameter('department', $department);
    }
}
