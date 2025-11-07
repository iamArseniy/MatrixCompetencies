<?php

namespace App\Repository;

use App\Entity\Exercise;
use App\Entity\ExerciseTestQuestion;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<ExerciseTestQuestion>
 */
class ExerciseTestQuestionRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, ExerciseTestQuestion::class);
    }
    public function save(ExerciseTestQuestion $exerciseTestQuestion): void
    {
        $this->getEntityManager()->persist($exerciseTestQuestion);
    }

    public function delete(ExerciseTestQuestion $exerciseTestQuestion): void
    {
        $this->getEntityManager()->remove($exerciseTestQuestion);
        $this->getEntityManager()->flush();
    }

    public function update(ExerciseTestQuestion $exerciseTestQuestion): void
    {
        $this->getEntityManager()->flush();
    }
    public function flush(): void
    {
        $this->getEntityManager()->flush();
    }

}
