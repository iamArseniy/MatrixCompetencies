<?php

namespace App\Service;

use App\Entity\Department;
use App\Entity\DepartmentCompetencyGroup;
use App\Entity\User;
use App\Repository\CompetencyGroupRepository;
use App\Repository\DepartmentRepository;
use App\Repository\UserRepository;
use App\Util\PaginationUtil;
use App\Util\SearchUtil;
use App\Util\SortUtil;
use Doctrine\Common\Collections\Collection;
use Symfony\Component\HttpFoundation\Request;

class DepartmentService
{
    private DepartmentRepository $departmentRepository;
    private DepartmentCompetencyGroupService $departmentCompetencyGroupService;
    private CompetencyGroupRepository $competencyGroupRepository;
    private UserService $userService;
    private PaginationUtil $paginationUtil;
    private SortUtil $sortUtil;
    private SearchUtil $searchUtil;

    public function __construct(DepartmentRepository $departmentRepository,  DepartmentCompetencyGroupService $departmentCompetencyGroupService, UserService $userService, CompetencyGroupRepository $competencyGroupRepository, PaginationUtil $paginationUtil, SortUtil $sortUtil, SearchUtil $searchUtil)
    {
        $this->departmentRepository = $departmentRepository;
        $this->departmentCompetencyGroupService = $departmentCompetencyGroupService;
        $this->userService = $userService;
        $this->competencyGroupRepository = $competencyGroupRepository;
        $this->paginationUtil = $paginationUtil;
        $this->sortUtil = $sortUtil;
        $this->searchUtil = $searchUtil;
    }

    public function createDepartment(string $name, int $leadId, ?string $description=null, ?array $users = [], ?array $competencyGroups = []): Department
    {
        $lead = $this->userService->getUserById($leadId);
        if ($lead === null) {
            throw new \DomainException("User for lead not found");
        }
        if (in_array("ROLE_LEAD", $lead->getRoles())) {
            throw new \DomainException("User $leadId is already leads some department");
        }

        $department = new Department();
        $department->setName($name);
        $department->setDescription($description);
        $department->setCreatedAt(new \DateTimeImmutable());
        $department->setIsActive(true);
        $department->setLead($lead);
        $this->departmentRepository->save($department);
        $data = ["role" => "ROLE_LEAD", "department" =>  $department];
        $this->userService->updateUser($lead, $data);
        if (!empty($users)) {
            foreach ($users as $user) {
                $user = $this->userService->getUserById($user);
                $userId = $user->getId();
                if ($user === null) {
                    throw new \DomainException("User for adding to department not found");
                }
                if ($user->getDepartment() !== null) {
                    throw new \DomainException("User $userId already belongs to another department");
                }
                if (in_array('ROLE_ADMIN', $user->getRoles()) || in_array('ROLE_LEAD', $user->getRoles())) {
                    throw new \DomainException("User $userId can\'t be moved to this department due to his role");
                }
                $data = ['department' => $department];
                $this->userService->updateUser($user, $data);
            }
        }
        if (!empty($competencyGroups)) {
            foreach ($competencyGroups as $competencyGroup) {
                $competencyGroup = $this->competencyGroupRepository->find($competencyGroup);
                if  ($competencyGroup === null) {
                    throw new \DomainException("Competency group not found");
                }
                $this->departmentCompetencyGroupService->createDepartmentCompetencyGroupConnection($competencyGroup, $department);
            }
        }
        return $this->updateDepartment($department, []);
    }

    public function updateDepartment(Department $department, array $data): Department
    {
        if (isset($data['name']) && !empty(trim($data['name']))) {
            $department->setName($data['name']);
        }
        if (isset($data['description']) && !empty(trim($data['description']))) {
            $department->setDescription($data['description']);
        }
        $department->setUsersCount();

        $this->departmentRepository->update();
        return $department;
    }

    public function changeLead(Department $department, User $newLead): void
    {
        $updateDepartment = $this->departmentRepository->findOneBy(['id' => $department->getId()]);
        $oldLeadId = $updateDepartment->getLead()->getId();
        $updateOldLead = $this->userService->getUserById($oldLeadId);
        if ($updateOldLead === null) {
            throw new \DomainException("Old lead user not found");
        }
        $this->userService->updateUser($updateOldLead, ["role" => "ROLE_EMPLOYEE"]);
        $updateDepartment->setLead($newLead);
        $this->departmentRepository->update();
        $this->userService->updateUser($newLead, ["role" => "ROLE_LEAD", 'department' => $department]);
    }

    public function deleteDepartment(Department $department): void
    {
        $this->departmentRepository->delete($department);
    }

    public function makeInactive(Department $department): void
    {
        $updateDepartment = $this->departmentRepository->find($department->getId());
        $updateDepartment->setIsActive(false);
        $updateDepartmentsCompetencyGroups = $this->departmentCompetencyGroupService->getDepartmentCompetencyGroupsByDepartment($department);
        $departmentUsers = $this->userService->getUsersByDepartment($department);
        foreach ($updateDepartmentsCompetencyGroups as $updateDepartmentsCompetencyGroup) {
            $updateDepartmentsCompetencyGroup->setIsActive(false);
        }
        foreach ($departmentUsers as $departmentUser) {
            if ($department->getLead() === $departmentUser) {
                $this->userService->updateUser($departmentUser, ["role" => "ROLE_EMPLOYEE", 'department' => null]);
            } else {
                $this->userService->updateUser($departmentUser, ["department" => null]);
            }
        }
        $updateDepartment->setLead(null);
        $this->departmentRepository->update();
    }

    public function getAllDepartments(): array
    {
        return $this->departmentRepository->findAll();
    }

    public function getAllActiveDepartments(Request $request): array
    {
        $qb = $this->departmentRepository->createActiveDepartmentQueryBuilder();

        $this->searchUtil->search($request, $qb, [
            'name',
            'description',
        ]);

        $this->sortUtil->sort($request, $qb);

        return $this->paginationUtil->paginate($request, $qb);
    }

    public function getDepartmentById(int $departmentId): ?Department
    {
        return $this->departmentRepository->findOneBy(['id' => $departmentId, 'isActive' => true]);
    }

    public function getDepartmentCompetencyGroups(Department $department): Collection
    {
        $departmentCompetencyGroups = $department->getDepartmentCompetencyGroups();
        return $departmentCompetencyGroups->map(function (DepartmentCompetencyGroup $departmentCompetencyGroup) {
            if ($departmentCompetencyGroup->isActive() === false) {
                return null;
            } else {
                return $departmentCompetencyGroup->getCompetencyGroup();
            }
        });
    }
}
