<?php

namespace App\Repository;

use App\Entity\Exercise;
use App\Entity\ExerciseRun;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\ORM\QueryBuilder;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Exercise>
 */
class ExerciseRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Exercise::class);
    }

    public function save(Exercise $exercise): void
    {
        $this->getEntityManager()->persist($exercise);
    }

    public function delete(Exercise $exercise): void
    {
        $this->getEntityManager()->remove($exercise);
        $this->getEntityManager()->flush();
    }

    public function update(Exercise $exercise): void
    {
        $this->getEntityManager()->flush();
    }

    public function beginTransaction(): void
    {
        $this->getEntityManager()->beginTransaction();
    }

    public function commit(): void
    {
        $this->getEntityManager()->commit();
    }

    public function rollback(): void
    {
        $this->getEntityManager()->rollback();
    }
    public function findVersionsNumbersByFirstExerciseId(int $firstExerciseId): array
    {
        $qb = $this->createQueryBuilder('e');
        $qb->select('e.version')
            ->where(
                $qb->expr()->orX(
                    $qb->expr()->eq('e.firstExercise', ':firstExerciseId'),
                    $qb->expr()->eq('e.id', ':firstExerciseId')
                )
            )
            ->setParameter('firstExerciseId', $firstExerciseId);
        $result = $qb->getQuery()->getArrayResult();

        return array_column($result, 'version');
    }
    public function findLastVersionByFirstExercise(int $exerciseId): ?Exercise
    {
        $qb = $this->createQueryBuilder('e');

        $qb->where(
            $qb->expr()->orX(
                $qb->expr()->eq('e.firstExercise', ':exerciseId'),
                $qb->expr()->andX(
                    $qb->expr()->eq('e.id', ':exerciseId'),
                    $qb->expr()->isNull('e.firstExercise')
                )
            )
        )
            ->setParameter('exerciseId', $exerciseId)
            ->orderBy('e.version', 'DESC')
            ->setMaxResults(1);

        return $qb->getQuery()->getOneOrNullResult();
    }

    public function createActiveExerciseQueryBuilder(): QueryBuilder
    {
        return $this->createQueryBuilder('exercise')
            ->andWhere('exercise.isActive = true');
    }

    public function createActiveExerciseBySkillsQueryBuilder(array $skills): QueryBuilder
    {
        if (empty($skills)) {
            return $this->createQueryBuilder('exercise')
                ->where('0 = 1');
        }

        return $this->createQueryBuilder('exercise')
            ->andWhere('exercise.isActive = true')
            ->andWhere('exercise.skill IN (:skills)')
            ->setParameter('skills', $skills);
    }
    public function findWithTestQuestions(int $id): ?Exercise
    {
        return $this->createQueryBuilder('e')
            ->leftJoin('e.exerciseTestQuestions', 'etq')
            ->addSelect('etq')
            ->leftJoin('etq.testQuestion', 'tq')
            ->addSelect('tq')
            ->leftJoin('tq.answerOptions', 'ao')
            ->addSelect('ao')
            ->where('e.id = :id')
            ->setParameter('id', $id)
            ->getQuery()
            ->getOneOrNullResult();
    }
    public function getExercisesWithStatusByUserAndSkillId(int $userId, int $skillId, bool $isActive): array
    {
        $results = $this->createQueryBuilder('e')
            ->select([
                'e.id AS id',
                'e.name AS name',
                'e.description AS description',
                'e.isActive AS is_active',
                'IDENTITY(e.creatorUser) AS creator_user_id',
                "CASE WHEN er.id IS NOT NULL THEN er.status ELSE 'NOT_BEGUN' END AS status"
            ])
            ->leftJoin(
                ExerciseRun::class,
                'er',
                'WITH',
                'er.exercise = e.id AND er.employee = :userId'
            )
            ->join('e.skill', 's')
            ->andWhere('s.id = :skillId')
            ->andWhere('e.isActive = :isActive')
            ->andWhere('e.published = :published')
            ->setParameter('userId', $userId)
            ->setParameter('skillId', $skillId)
            ->setParameter('isActive', $isActive)
            ->setParameter('published', true)
            ->getQuery()
            ->getResult();
        return $results;
    }

    public function getOneExerciseWithStatusByUser(int $userId,bool $isActive, int $exerciseId): ?array
    {
        $results = $this->createQueryBuilder('e')
            ->select([
                'e.id AS id',
                'e.name AS name',
                'e.description AS description',
                'e.isActive AS is_active',
                'cu.firstName AS creator_name',
                'cu.lastName AS creator_surname',
                "CASE WHEN er.id IS NOT NULL THEN er.status ELSE 'NOT_BEGUN' END AS status"
            ])
            ->leftJoin(
                ExerciseRun::class,
                'er',
                'WITH',
                'er.exercise = e.id AND er.employee = :userId'
            )
            ->join('e.skill', 's')
            ->join('e.creatorUser', 'cu')
            ->andWhere('e.id = :exerciseId')
            ->andWhere('e.isActive = :isActive')
            ->andWhere('e.published = :published')
            ->setParameter('userId', $userId)
            ->setParameter('exerciseId', $exerciseId)
            ->setParameter('isActive', $isActive)
            ->setParameter('published', true)
            ->setMaxResults(1)
            ->getQuery()
            ->getResult();
        if ($results === null) {
            return null;
        }
        return $results;
    }

    public function getOneExerciseWithStatusByUserAndSkillId(int $userId, int $skillId, bool $isActive, int $exerciseId): ?array
    {
        $results = $this->createQueryBuilder('e')
            ->select([
                'e.id AS id',
                'e.name AS name',
                'e.description AS description',
                'e.isActive AS is_active',
                'cu.firstName AS creator_name',
                'cu.lastName AS creator_surname',
                'e.maxScore AS maxScore',
                "CASE WHEN er.id IS NOT NULL THEN er.status ELSE 'NOT_BEGUN' END AS status"
            ])
            ->leftJoin(
                ExerciseRun::class,
                'er',
                'WITH',
                'er.exercise = e.id AND er.employee = :userId'
            )
            ->join('e.skill', 's')
            ->join('e.creatorUser', 'cu')
            ->andWhere('e.id = :exerciseId')
            ->andWhere('e.isActive = :isActive')
            ->andWhere('e.published = :published')
            ->setParameter('userId', $userId)
            ->setParameter('skillId', $skillId)
            ->setParameter('exerciseId', $exerciseId)
            ->setParameter('isActive', $isActive)
            ->setParameter('published', true)
            ->getQuery()
            ->getResult();
        if ($results === null) {
            return null;
        }
        return $results;
    }

}
