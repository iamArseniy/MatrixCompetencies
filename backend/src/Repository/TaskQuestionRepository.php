<?php

namespace App\Repository;

use App\Entity\TaskQuestion;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\ORM\QueryBuilder;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<TaskQuestion>
 */
class TaskQuestionRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, TaskQuestion::class);
    }

    public function save(TaskQuestion $taskQuestion): void
    {
        $this->getEntityManager()->persist($taskQuestion);
        $this->getEntityManager()->flush();
    }

    public function delete(TaskQuestion $taskQuestion): void
    {
        $this->getEntityManager()->remove($taskQuestion);
        $this->getEntityManager()->flush();
    }

    public function update(TaskQuestion $taskQuestion): void
    {
        $this->getEntityManager()->flush();
    }

    public function createActiveSkillQueryBuilder(): QueryBuilder
    {
        return $this->createQueryBuilder('taskQuestion')
            ->andWhere('taskQuestion.isActive = true');
    }

    public function copyTaskQuestion(int $currentExerciseId, int $finalExerciseId): ?int
    {
        $sql = "
        INSERT INTO task_question (
            exercise_id, text, hint, is_active,image,name
        )
        SELECT
            :newExerciseId,
            text,
            hint,
            is_active,
            image,
            name,
        FROM task_question
        WHERE exercise_id = :originalExerciseId
        RETURNING id
    ";

        $stmt = $this->connection->prepare($sql);
        $stmt->bindValue('originalExerciseId', $currentExerciseId);
        $stmt->bindValue('newExerciseId', $finalExerciseId);

        $result = $stmt->executeQuery();

        $row = $result->fetchAssociative();
        return $row ? $row['id'] : null;
    }
}
