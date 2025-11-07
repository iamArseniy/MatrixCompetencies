<?php

namespace App\Repository;

use App\Entity\CompetencyGroup;
use App\Entity\UserCompetencyScore;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\ORM\QueryBuilder;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<CompetencyGroup>
 */
class CompetencyGroupRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, CompetencyGroup::class);
    }

    public function save(CompetencyGroup $competencyGroup): void
    {
        $this->getEntityManager()->persist($competencyGroup);
        $this->getEntityManager()->flush();
        $this->getEntityManager()->refresh($competencyGroup);
    }

    public function delete(CompetencyGroup $competencyGroup): void
    {
        $this->getEntityManager()->remove($competencyGroup);
        $this->getEntityManager()->flush();
    }

    public function update(): void
    {
        $this->getEntityManager()->flush();
    }

    public function createActiveCompetencyGroupQueryBuilder(): QueryBuilder
    {
        return $this->createQueryBuilder('competency_group')
            ->andWhere('competency_group.isActive = true');
    }
    public function getCompetencyGroupsByUserId(int $userId): array
    {
        $em = $this->getEntityManager();

        return $this->createQueryBuilder('cg')
            ->select('DISTINCT cg')
            ->leftJoin('cg.departmentCompetencyGroups', 'dcg', 'WITH', 'dcg.isActive = TRUE')
            ->leftJoin('dcg.department', 'd')
            ->leftJoin('d.users', 'u')
            ->orWhere('u.id = :userId')
            ->orWhere(
                $em->getExpressionBuilder()->exists(
                    $em->createQueryBuilder()
                        ->select('1')
                        ->from(UserCompetencyScore::class, 'ucs')
                        ->join('ucs.competency', 'c')
                        ->where('c.competencyGroup = cg')
                        ->andWhere('ucs.employee = :userId')
                        ->getDQL()
                )
            )
            ->andWhere('cg.isActive = TRUE')
            ->setParameter('userId', $userId)
            ->getQuery()
            ->getResult();
    }
    public function getDepartmentCompetencyGroupsByUserId(int $userId): array
    {
        return $this->createQueryBuilder('cg')
            ->join('cg.departmentCompetencyGroups', 'dcg')
            ->join('dcg.department', 'd')
            ->join('d.users', 'u')
            ->where('u.id = :userId')
            ->andWhere('dcg.isActive = TRUE')
            ->andWhere('cg.isActive = TRUE')
            ->setParameter('userId', $userId)
            ->select('cg')
            ->getQuery()
            ->getResult();
    }

    public function createCompetencyGroupsByDepartmentQueryBuilder(int $departmentId): QueryBuilder
    {
        return $this->createQueryBuilder('cg')
            ->innerJoin('cg.departmentCompetencyGroups', 'dcg')
            ->where('dcg.department = :departmentId')
            ->andWhere('dcg.isActive = true')
            ->andWhere('cg.isActive = true')
            ->setParameter('departmentId', $departmentId);
    }
}
