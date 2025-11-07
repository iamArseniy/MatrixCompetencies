<?php

namespace App\Service;

use App\Entity\Competency;
use App\Entity\Department;
use App\Entity\Skill;
use App\Entity\User;
use App\Repository\SkillRepository;
use App\Repository\CompetencyRepository;
use App\Util\PaginationUtil;
use App\Util\SearchUtil;
use App\Util\SortUtil;
use Symfony\Component\HttpFoundation\Request;

class SkillService
{
    private SkillRepository $skillRepository;
    private CompetencyRepository $competencyRepository;
    private ExerciseService $exerciseService;
    private PaginationUtil $paginationUtil;
    private SortUtil $sortUtil;
    private SearchUtil $searchUtil;
    private UserSkillScoreService $userSkillScoreService;

    public function __construct(SkillRepository $skillRepository, CompetencyRepository $competencyRepository, PaginationUtil $paginationUtil, SortUtil $sortUtil, SearchUtil $searchUtil, UserSkillScoreService $userSkillScoreService, ExerciseService $exerciseService)
    {
        $this->skillRepository = $skillRepository;
        $this->competencyRepository = $competencyRepository;
        $this->paginationUtil = $paginationUtil;
        $this->sortUtil = $sortUtil;
        $this->searchUtil = $searchUtil;
        $this->userSkillScoreService = $userSkillScoreService;
        $this->exerciseService = $exerciseService;
    }

    public function createSkill(
        string     $name,
        ?string    $description,
        int        $priority,
        int $competencyId
    ): Skill
    {
        if ($this->skillRepository->findOneBy(['name' => $name])) {
            throw new \DomainException('Skill already exists');
        }
        $skill = new Skill();
        $skill->setName($name);
        $skill->setDescription($description);
        $skill->setPriority($priority);
        $competency = $this->competencyRepository->findOneBy(['id' => $competencyId]);
        if ($competency === null) {
            throw new \DomainException("Competency not found");
        }
        $skill->setCompetency($competency);
        $skill->setCreatedAt(new \DateTimeImmutable());
        $skill->setIsActive(true);
        $this->skillRepository->save($skill);
        return $skill;
    }

    public function updateSkill(Skill $skill, array $data): Skill
    {
        if (isset($data['name']) && !empty(trim($data['name']))) {
            $skill->setName($data['name']);
        }
        if (isset($data['description']) && !empty(trim($data['description']))) {
            $skill->setDescription($data['description']);
        }
        if (isset($data['priority']) && !empty(trim($data['priority']))) {
            $priority = $data['priority'];
            if (!in_array($priority, [1, 2, 3], true)) {
                throw new \DomainException("Wrong priority value. It must be integer 1-3.");
            }
            $skill->setPriority($data['priority']);
        }
        if (isset($data['competency']) && !empty(trim($data['competency']))) {
            $skill->setCompetency($data['competency']);
        }
        $this->skillRepository->update($skill);
        return $skill;
    }

    public function deleteSkill(Skill $skill): void
    {
        $this->skillRepository->delete($skill);
    }

    public function makeInactive(Skill $skill): void
    {
        $skill->setIsActive(false);
        $skill->setCompetency(null);
        $userSkillScores = $this->userSkillScoreService->getAllBySkill($skill);
        foreach ($userSkillScores as $userSkillScore) {
            $this->userSkillScoreService->deleteUserSkillScore($userSkillScore);
        }
        $skillExercises = $skill->getExercises();
        foreach ($skillExercises as $exercise) {
            $this->exerciseService->makeInactive($exercise);
        }
        $this->skillRepository->update($skill);
    }

    public function getAllSkills(): array
    {
        return $this->skillRepository->findAll();
    }

    public function getAllActiveSkills(Request $request): array
    {
        $qb = $this->skillRepository->createActiveSkillQueryBuilder();

        $this->searchUtil->search($request, $qb, [
            'name',
            'description',
        ]);

        $this->sortUtil->sort($request, $qb);

        return $this->paginationUtil->paginate($request, $qb);
    }

    public function getSkillById(int $id): ?Skill
    {
        return $this->skillRepository->findOneBy(['id'=>$id,'isActive' => true]);
    }

    public function getSkillByName(string $name): ?Skill
    {
        return $this->skillRepository->findOneBy(['name' => $name]);
    }

    public function getSkillsByCompetency(int $competencyId, Request $request): array
    {
        $qb = $this->skillRepository->createSkillsByCompetencyQueryBuilder($competencyId);

        $this->searchUtil->search($request, $qb, [
            'name',
            'description',
        ]);

        $this->sortUtil->sort($request, $qb);

        return $this->paginationUtil->paginate($request, $qb);
    }

    public function getSkillsByCompetencyWithoutPagination(Competency $competency): array
    {
        return $this->skillRepository->findBy(['competency' => $competency, 'isActive' => true]);
    }

    public function getSkillScoreByUserAndCompetency(User $user, Competency $competency): array
    {
        return $this->skillRepository->findByUserAndCompetency($user, $competency);
    }
    public function getSkillScoreByUserAndCompetencyForMatrix(User $user, Competency $competency): array
    {
        return $this->skillRepository->findByUserAndCompetencyForMatrix($user, $competency);
    }
    public function getSkillsByDepartment(Department $department, Request $request): array
    {
        $competencies = $this->competencyRepository->findCompetenciesByDepartment($department);
        $qb = $this->skillRepository->createSkillsByCompetencyArrayQueryBuilder($competencies);

        $this->searchUtil->search($request, $qb, [
            'name',
            'description',
        ]);

        $this->sortUtil->sort($request, $qb);

        return $this->paginationUtil->paginate($request, $qb);

    }
}
