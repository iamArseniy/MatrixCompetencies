<?php

namespace App\Service;

use App\Entity\CompetencyGroup;
use App\Entity\Department;
use App\Entity\DepartmentCompetencyGroup;
use App\Repository\DepartmentCompetencyGroupRepository;

class DepartmentCompetencyGroupService
{
    private DepartmentCompetencyGroupRepository $departmentCompetencyGroupRepository;

    public function __construct(DepartmentCompetencyGroupRepository $departmentCompetencyGroupRepository)
    {
        $this->departmentCompetencyGroupRepository = $departmentCompetencyGroupRepository;
    }

    public function createDepartmentCompetencyGroupConnection(CompetencyGroup $competencyGroup, Department $department): DepartmentCompetencyGroup
    {
        $departmentCompetencyGroup = new DepartmentCompetencyGroup();
        $departmentCompetencyGroup->setCompetencyGroup($competencyGroup);
        $departmentCompetencyGroup->setDepartment($department);
        $departmentCompetencyGroup->setIsActive(true);
        $this->departmentCompetencyGroupRepository->save($departmentCompetencyGroup);

        return $departmentCompetencyGroup;
    }

    public function makeActive(DepartmentCompetencyGroup $departmentCompetencyGroup): void
    {
        $departmentCompetencyGroup->setIsActive(true);
        $this->departmentCompetencyGroupRepository->update();
    }

    public function deleteDepartmentCompetencyGroup(DepartmentCompetencyGroup $departmentCompetencyGroup): void
    {
        $this->departmentCompetencyGroupRepository->delete($departmentCompetencyGroup);
    }

    public function makeInactive(DepartmentCompetencyGroup $departmentCompetencyGroup): void
    {
        $departmentCompetencyGroup->setIsActive(false);
        $this->departmentCompetencyGroupRepository->update();
    }

    public function getDepartmentCompetencyGroupByAll(Department $department, CompetencyGroup $competencyGroup): ?DepartmentCompetencyGroup
    {
        return $this->departmentCompetencyGroupRepository->findOneBy(['department' => $department, 'competencyGroup' => $competencyGroup, 'isActive' => true]);
    }

    public function getDepartmentCompetencyGroupByAllWithInactive(Department $department, CompetencyGroup $competencyGroup): ?DepartmentCompetencyGroup
    {
        return $this->departmentCompetencyGroupRepository->findOneBy(['department' => $department, 'competencyGroup' => $competencyGroup]);
    }

    public function getDepartmentCompetencyGroupsByDepartment(Department $department): array
    {
        return $this->departmentCompetencyGroupRepository->findBy(['department' => $department, 'isActive' => true]);
    }

    public function getDepartmentCompetencyGroupsByCompetencyGroup(CompetencyGroup $competencyGroup): array
    {
        return $this->departmentCompetencyGroupRepository->findBy(['competencyGroup' => $competencyGroup, 'isActive' => true]);
    }

    public function getActiveDepartmentsByCompetencyGroup(CompetencyGroup $competencyGroup): array
    {
        $departmentCompetencyGroups = $this->getDepartmentCompetencyGroupsByCompetencyGroup($competencyGroup);
        $departments = [];

        foreach ($departmentCompetencyGroups as $departmentCompetencyGroup) {
            $departments[] = $departmentCompetencyGroup->getDepartment();
        }

        return $departments;
    }

}
