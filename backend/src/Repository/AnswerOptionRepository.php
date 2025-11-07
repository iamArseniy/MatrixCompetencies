<?php

namespace App\Repository;

use App\Entity\AnswerOption;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<AnswerOption>
 */
class AnswerOptionRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, AnswerOption::class);
    }

    public function save(AnswerOption $answerOption): void
    {
        $this->getEntityManager()->persist($answerOption);
        $this->getEntityManager()->flush();
    }
    public function delete(AnswerOption $answerOption): void
    {
        $this->getEntityManager()->remove($answerOption);
        $this->getEntityManager()->flush();
    }

    public function update(AnswerOption $answerOption): void
    {
        $this->getEntityManager()->flush();
    }
}
