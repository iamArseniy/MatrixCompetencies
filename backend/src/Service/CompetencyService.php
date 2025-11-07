<?php

namespace App\Service;

use App\Entity\Competency;
use App\Entity\CompetencyGroup;
use App\Entity\Department;
use App\Entity\DepartmentCompetencyGroup;
use App\Entity\User;
use App\Enum\CompetencyType;
use App\Repository\CompetencyRepository;
use App\Repository\CompetencyGroupRepository;
use App\Util\FilterUtil;
use App\Util\PaginationUtil;
use App\Util\SearchUtil;
use App\Util\SortUtil;
use Doctrine\Common\Collections\Collection;
use Symfony\Component\HttpFoundation\Request;

class CompetencyService
{
    private CompetencyRepository $competencyRepository;
    private PaginationUtil $paginationUtil;

    private CompetencyGroupRepository $competencyGroupRepository;
    private UserCompetencyScoreService $userCompetencyScoreService;
    private SkillService $skillService;
    private SortUtil $sortUtil;
    private SearchUtil $searchUtil;
    private FilterUtil $filterUtil;

    public function __construct(CompetencyRepository $competencyRepository, CompetencyGroupRepository $competencyGroupRepository, PaginationUtil $paginationUtil, SortUtil $sortUtil, FilterUtil $filterUtil, SearchUtil $searchUtil, SkillService $skillService, UserCompetencyScoreService $userCompetencyScoreService)
    {
        $this->competencyRepository = $competencyRepository;
        $this->competencyGroupRepository = $competencyGroupRepository;
        $this->paginationUtil = $paginationUtil;
        $this->sortUtil = $sortUtil;
        $this->filterUtil = $filterUtil;
        $this->searchUtil = $searchUtil;
        $this->skillService = $skillService;
        $this->userCompetencyScoreService = $userCompetencyScoreService;
    }

    public function createCompetency(string $name, int $competencyGroupId, string $type, ?string $description = null): Competency
    {
        $competencyGroup = $this->competencyGroupRepository->findOneBy(['id' => $competencyGroupId]);
        if ($competencyGroup === null) {
            throw new \DomainException("Competency Group not found");
        }

        $competency = new Competency();
        $competency->setName($name);
        $competency->setDescription($description);
        $competency->setCreatedAt(new \DateTimeImmutable());
        $competency->setCompetencyGroup($competencyGroup);
        $competency->setIsActive(true);
        if ($type == CompetencyType::HARD->value) {
            $competency->setType(CompetencyType::HARD);
        } else {
            $competency->setType(CompetencyType::SOFT);
        }
        $this->competencyRepository->save($competency);

        return $competency;
    }

    public function updateCompetency(Competency $competency, array $data): Competency
    {
        if (isset($data['name']) && !empty(trim($data['name']))) {
            $competency->setName($data['name']);
        }
        if (isset($data['description']) && !empty(trim($data['description']))) {
            $competency->setDescription($data['description']);
        }
        if (isset($data['type']) && !empty(trim($data['type']))) {
            if (trim($data['type']) != CompetencyType::HARD->value && trim($data['type']) != CompetencyType::SOFT->value) {
                throw  new \DomainException("Right type is required");
            }
            if (trim($data['type']) == CompetencyType::HARD->value) {
                $competency->setType(CompetencyType::HARD);
            } else {
                $competency->setType(CompetencyType::SOFT);
            }
        }
        if (isset($data['competency_group_id']) && !empty(trim($data['competency_group_id']))) {
            $competencyGroup = $this->competencyGroupRepository->findOneBy(['id' => $data['competency_group_id']]);
            if ($competencyGroup === null) {
                throw new \DomainException("Competency Group not found");
            }
            $competency->setCompetencyGroup($competencyGroup);
        }

        $this->competencyRepository->update();
        return $competency;
    }

    public function deleteCompetency(Competency $competency): void
    {
        $this->competencyRepository->delete($competency);
    }

    public function makeInactive(Competency $competency): void
    {
        $updateCompetency = $this->competencyRepository->find($competency->getId());
        $updateSkills = $updateCompetency->getSkills();
        foreach ($updateSkills as $skill) {
            $this->skillService->updateSkill($skill, ['competency' => null]);
            $this->skillService->makeInactive($skill);
        }
        $userCompetencyScores = $this->userCompetencyScoreService->getAllByCompetency($competency);
        foreach ($userCompetencyScores as $userCompetencyScore) {
            $this->userCompetencyScoreService->deleteUserCompetencyScore($userCompetencyScore);
        }
        $updateCompetency->setIsActive(false);
        $updateCompetency->setCompetencyGroup(null);
        $this->competencyRepository->update();
    }

    public function getAllCompetencies(): array
    {
        return $this->competencyRepository->findAll();
    }

    //если надо получить все компетенции, используйте этот метод пожалуйста
    public function getAllActiveCompetencies(Request $request): array
    {
        $qb = $this->competencyRepository->createActiveCompetencyQueryBuilder();

        $this->filterUtil->filter($request, $qb, [
            'type',
        ]);

        $this->searchUtil->search($request, $qb, [
            'name',
            'description',
        ]);

        $this->sortUtil->sort($request, $qb);

        return $this->paginationUtil->paginate($request, $qb);
    }

    public function getAllActiveCompetenciesForLead(Request $request, ?Collection $competencyGroups = null): array
    {
        if ($competencyGroups !== null) {
            $competencyGroups = $competencyGroups->filter(function ($competencyGroup) {
                return $competencyGroup !== null;
            });
            $qb = $this->competencyRepository->createActiveCompetencyQueryBuilderForLead($competencyGroups);
        } else {
            $qb = $this->competencyRepository->createActiveCompetencyQueryBuilder();
        }

        $this->filterUtil->filter($request, $qb, [
            'type',
        ]);

        $this->searchUtil->search($request, $qb, [
            'name',
            'description',
        ]);

        $this->sortUtil->sort($request, $qb);

        return $this->paginationUtil->paginate($request, $qb);
    }

    public function getAllActiveCompetenciesWithoutPagination(): array
    {
        return $this->competencyRepository->findBy(['isActive' => true]);
    }

    public function getAllActiveCompetenciesWithoutPaginationForLead(Collection $competencyGroups): array
    {
        $competencyGroups = $competencyGroups->filter(function ($competencyGroup) {
            return $competencyGroup !== null;
        });
        return $this->competencyRepository->findAllActiveCompetenciesWithoutPaginationForLead($competencyGroups);
    }

    public function getCompetencyById(int $competencyId): ?Competency
    {
        return $this->competencyRepository->findOneBy(['id' => $competencyId, 'isActive' => true]);
    }

    public function getCompetenciesByDepartment(Department $department): array
    {
        return $this->competencyRepository->findCompetenciesByDepartment($department);
    }
    public function getAllCompetencyByCompetencyGroupId(Request $request, int $competencyGroupId): array
    {
        $qb = $this->competencyRepository->findCompetenciesByCompetencyGroupId($competencyGroupId);

        $this->filterUtil->filter($request, $qb, [
            'type',
        ]);

        $this->searchUtil->search($request, $qb, [
            'name',
            'description',
        ]);

        $this->sortUtil->sort($request, $qb);

        return $this->paginationUtil->paginate($request, $qb);
    }

    public function getCompetenciesByCompetencyGroup(CompetencyGroup $competencyGroup): array
    {
        return $this->competencyRepository->findBy(['competencyGroup' => $competencyGroup, 'isActive' => true]);
    }

    public function getCompetencyGroupById(int $competencyGroupId): ?CompetencyGroup
    {
        return $this->competencyGroupRepository->findOneBy(['id' => $competencyGroupId, 'isActive' => true]);
    }
}
