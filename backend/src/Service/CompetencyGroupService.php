<?php

namespace App\Service;

use App\Entity\CompetencyGroup;
use App\Entity\Department;
use App\Entity\DepartmentCompetencyGroup;
use App\Entity\User;
use App\Repository\CompetencyGroupRepository;
use App\Repository\DepartmentRepository;
use App\Util\FilterUtil;
use App\Util\PaginationUtil;
use App\Util\SearchUtil;
use App\Util\SortUtil;
use Symfony\Component\HttpFoundation\Request;
use Doctrine\Common\Collections\Collection;

class CompetencyGroupService
{
    private CompetencyGroupRepository $competencyGroupRepository;
    private CompetencyService $competencyService;
    private DepartmentCompetencyGroupService $departmentCompetencyGroupService;
    private DepartmentRepository $departmentRepository;
    private PaginationUtil $paginationUtil;
    private SortUtil $sortUtil;
    private SearchUtil $searchUtil;

    public function __construct(CompetencyGroupRepository $competencyGroupRepository,  CompetencyService $competencyService,  DepartmentCompetencyGroupService $departmentCompetencyGroupService, PaginationUtil $paginationUtil, SortUtil $sortUtil, DepartmentRepository $departmentRepository, SearchUtil $searchUtil)
    {
        $this->competencyGroupRepository = $competencyGroupRepository;
        $this->competencyService = $competencyService;
        $this->departmentCompetencyGroupService = $departmentCompetencyGroupService;
        $this->departmentRepository = $departmentRepository;
        $this->paginationUtil = $paginationUtil;
        $this->sortUtil = $sortUtil;
        $this->searchUtil = $searchUtil;
    }

    public function createCompetencyGroup(string $name, ?string $description=null): CompetencyGroup
    {
        $competencyGroup =  new CompetencyGroup();
        $competencyGroup->setName($name);
        $competencyGroup->setDescription($description);
        $competencyGroup->setCreatedAt(new \DateTimeImmutable());
        $competencyGroup->setIsActive(true);

        $this->competencyGroupRepository->save($competencyGroup);

        return $competencyGroup;
    }

    public function updateCompetencyGroup(CompetencyGroup $competencyGroup, array $data): CompetencyGroup
    {
        if (isset($data['name']) && !empty(trim($data['name']))) {
            $competencyGroup->setName(trim($data['name']));
        }
        if (isset($data['description']) && !empty(trim($data['description']))) {
            $competencyGroup->setDescription($data['description']);
        }
        if (isset($data['departments']) && is_array($data['departments'])) {
            $departmentCompetencyGroups = $this->departmentCompetencyGroupService->getDepartmentCompetencyGroupsByCompetencyGroup($competencyGroup);
            foreach ($departmentCompetencyGroups as $departmentCompetencyGroup) {
                $this->departmentCompetencyGroupService->makeInactive($departmentCompetencyGroup);
            }
            if (!empty($data['departments'])) {
                foreach ($data['departments'] as $departmentId) {
                    if(!preg_match('/^[1-9][0-9]*$/', $departmentId)) {
                        throw new \DomainException('Invalid department ID format');
                    }
                    $department = $this->departmentRepository->findOneBy(['id' => $departmentId, 'isActive' => true]);
                    if ($department === null) {
                        throw new \DomainException('Invalid department ID');
                    }
                    $departmentCompetencyGroup = $this->departmentCompetencyGroupService->getDepartmentCompetencyGroupByAllWithInactive($department, $competencyGroup);
                    if ($departmentCompetencyGroup === null) {
                        $this->departmentCompetencyGroupService->createDepartmentCompetencyGroupConnection($competencyGroup, $department);
                    } else {
                        $this->departmentCompetencyGroupService->makeActive($departmentCompetencyGroup);
                    }
                }
            }
        }

        $this->competencyGroupRepository->update();
        return $competencyGroup;
    }

    public function deleteCompetencyGroup(CompetencyGroup $competencyGroup): void
    {
        $this->competencyGroupRepository->delete($competencyGroup);
    }

    public function makeInactive(CompetencyGroup $competencyGroup): void
    {
        $updateCompetencyGroup = $this->competencyGroupRepository->find($competencyGroup->getId());
        $updateCompetencies = $updateCompetencyGroup->getCompetencies();
        $updateDepartmentsCompetencyGroups = $this->departmentCompetencyGroupService->getDepartmentCompetencyGroupsByCompetencyGroup($competencyGroup);
        foreach ($updateCompetencies as $competency) {
            $this->competencyService->makeInactive($competency);
        }
        foreach ($updateDepartmentsCompetencyGroups as $updateDepartmentsCompetencyGroup) {
            $updateDepartmentsCompetencyGroup->setIsActive(false);
        }
        $updateCompetencyGroup->setIsActive(false);
        $this->competencyGroupRepository->update();
    }

    public function getAllCompetencyGroups(): array
    {
        return $this->competencyGroupRepository->findAll();
    }

    public function getAllActiveCompetencyGroups(Request $request): array
    {
        $qb = $this->competencyGroupRepository->createActiveCompetencyGroupQueryBuilder();

        $this->searchUtil->search($request, $qb, [
            'name',
            'description',
        ]);

        $this->sortUtil->sort($request, $qb);

        return $this->paginationUtil->paginate($request, $qb);
    }

    public function getCompetencyGroupById(int $competencyGroupId): ?CompetencyGroup
    {
        return $this->competencyGroupRepository->findOneBy(['id' => $competencyGroupId, 'isActive' => true]);
    }

    public function getCompetencyGroupDepartments(CompetencyGroup $competencyGroup): Collection
    {
        $departmentCompetencyGroups = $competencyGroup->getDepartmentCompetencyGroups();
        return $departmentCompetencyGroups->map(function (DepartmentCompetencyGroup $departmentCompetencyGroup) {
            if ($departmentCompetencyGroup->isActive() === false) {
                return null;
            } else {
                return $departmentCompetencyGroup->getDepartment();
            }
        });
    }

    public function getUsersCompetencyGroups(User $user): array
    {
        return $this->competencyGroupRepository->getCompetencyGroupsByUserId($user->getId());
    }

    public function getCompetencyGroupsByDepartmentId(Request $request, int $departmentId): array
    {
        $qb = $this->competencyGroupRepository->createCompetencyGroupsByDepartmentQueryBuilder($departmentId);

        $this->searchUtil->search($request, $qb, [
            'name',
            'description',
        ]);

        $this->sortUtil->sort($request, $qb);

        return $this->paginationUtil->paginate($request, $qb);
    }

    public function isCompetencyGroupInHisDepartment(int $competencyGroupId, User $user): bool
    {
        $competencyGroup = $this->getCompetencyGroupById($competencyGroupId);
        if ($competencyGroup === null) {
            throw new \DomainException('CompetencyGroup not found');
        }
        $departments = $this->getCompetencyGroupDepartments($this->getCompetencyGroupById($competencyGroupId));
        foreach ($departments as $department) {
            if ($user->getDepartment() === $department->getId()) {
                return true;
            }
        }
        return false;
    }
}
