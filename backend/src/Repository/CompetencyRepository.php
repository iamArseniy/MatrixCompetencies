<?php

namespace App\Repository;

use App\Entity\Competency;
use App\Entity\Department;
use App\Entity\User;
use App\Service\CompetencyGroupService;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\QueryBuilder;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Competency>
 */
class CompetencyRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Competency::class);
    }

    public function save(Competency $competency): void
    {
        $this->getEntityManager()->persist($competency);
        $this->getEntityManager()->flush();
    }

    public function update(): void
    {
        $this->getEntityManager()->flush();
    }

    public function delete(Competency $competency): void
    {
        $this->getEntityManager()->remove($competency);
        $this->getEntityManager()->flush();
    }

    public function createActiveCompetencyQueryBuilder(): QueryBuilder
    {
        return $this->createQueryBuilder('competency')
            ->andWhere('competency.isActive = true');
    }
    public function findCompetenciesByDepartment(Department $department): array
    {
        return $this->createQueryBuilder('c')
            ->join('c.competencyGroup', 'cg')
            ->join('cg.departmentCompetencyGroups', 'dcg')
            ->join('dcg.department', 'd')
            ->where('d.id = :departmentId')
            ->andWhere('dcg.isActive = :isActive')
            ->setParameter('departmentId', $department->getId())
            ->setParameter('isActive', true)
            ->getQuery()
            ->getResult();
    }

    public function findCompetenciesByCompetencyGroupId(int $competencyGroupId): QueryBuilder
    {
        return $this->createQueryBuilder('c')
            ->where('c.competencyGroup = :competencyGroupId')
            ->andWhere('c.isActive = true')
            ->setParameter('competencyGroupId', $competencyGroupId);
    }

    public function findAllActiveCompetenciesWithoutPaginationForLead(Collection $competencyGroups): array
    {
        return $this->createQueryBuilder('c')
            ->where('c.isActive = true')
            ->andWhere('c.competencyGroup IN (:competencyGroups)')
            ->setParameter('competencyGroups', $competencyGroups)
            ->getQuery()
            ->getResult();
    }

    public function createActiveCompetencyQueryBuilderForLead(Collection $competencyGroups): QueryBuilder
    {
        return $this->createQueryBuilder('competency')
            ->andWhere('competency.isActive = true')
            ->andWhere('competency.competencyGroup IN (:competencyGroups)')
            ->setParameter('competencyGroups', $competencyGroups);
    }
}
