<?php

namespace App\Repository;

use App\Entity\DepartmentCompetencyGroup;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<DepartmentCompetencyGroup>
 */
class DepartmentCompetencyGroupRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, DepartmentCompetencyGroup::class);
    }

    public function save(DepartmentCompetencyGroup $departmentCompetencyGroup): void
    {
        $this->getEntityManager()->persist($departmentCompetencyGroup);
        $this->getEntityManager()->flush();
    }

    public function delete(DepartmentCompetencyGroup $departmentCompetencyGroup): void
    {
        $this->getEntityManager()->remove($departmentCompetencyGroup);
        $this->getEntityManager()->flush();
    }

    public function update(): void
    {
        $this->getEntityManager()->flush();
    }
}
