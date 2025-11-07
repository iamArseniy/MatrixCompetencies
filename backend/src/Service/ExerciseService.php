<?php

namespace App\Service;

use App\Command\CreateExerciseCommand;
use App\Command\CreateNewVersionExerciseCommand;
use App\Entity\Exercise;
use App\Enum\ExerciseType;
use App\Repository\ExerciseRepository;
use App\Repository\ExerciseTestQuestionRepository;
use App\Repository\SkillRepository;
use App\Repository\TaskQuestionRepository;
use App\Repository\UserRepository;
use App\Util\FilterUtil;
use App\Util\PaginationUtil;
use App\Util\SearchUtil;
use Symfony\Component\HttpFoundation\Request;

class ExerciseService
{
    private ExerciseRepository $exerciseRepository;
    private SkillRepository $skillRepository;
    private UserRepository $userRepository;
    private TaskQuestionService $taskQuestionService;
    private PaginationUtil $paginationUtil;
    private FilterUtil $filterUtil;
    private SearchUtil $searchUtil;

    public function __construct(ExerciseRepository $exerciseRepository,SkillRepository $skillRepository, UserRepository $userRepository, PaginationUtil $paginationUtil, FilterUtil $filterUtil, SearchUtil $searchUtil, TaskQuestionService $taskQuestionService)
    {
        $this->exerciseRepository = $exerciseRepository;
        $this->skillRepository = $skillRepository;
        $this->userRepository = $userRepository;
        $this->paginationUtil = $paginationUtil;
        $this->filterUtil = $filterUtil;
        $this->searchUtil = $searchUtil;
        $this->taskQuestionService = $taskQuestionService;
    }

    public function createExercise(
        CreateExerciseCommand $createExerciseCommand
    ): Exercise
    {
        $skill = $this->skillRepository->findOneBy(['id' => $createExerciseCommand->skillId]);
        if ($skill === null) {
            throw new \DomainException("Skill not found");
        }
        $creatorUser = $this->userRepository->findOneBy(['id' => $createExerciseCommand->creatorUserId]);
        if ($creatorUser === null) {
            throw new \DomainException("Creator user not found");
        }
        $exercise = new Exercise();
        $exercise->setName($createExerciseCommand->name);
        $exercise->setDescription($createExerciseCommand->description);
        if ($createExerciseCommand->type == ExerciseType::TEST->value) {
            $exercise->setType(ExerciseType::TEST);
        } else {
            $exercise->setType(ExerciseType::TASK);
        }
        $exercise->setPublished($createExerciseCommand->published);
        $exercise->setSkill($skill);
        $exercise->setCreatorUser($creatorUser);
        $exercise->setCreatedAt(new \DateTimeImmutable());
        $exercise->setVersion(1);
        $exercise->setIsActive(true);
        $exercise->setFirstExercise(null);
        return $exercise;
    }

    public function createNewVersionExercise(
        CreateNewVersionExerciseCommand $createNewVersionExerciseCommand
    ): Exercise
    {
        $creatorUser = $this->userRepository->findOneBy(['id' => $createNewVersionExerciseCommand->creatorUserId]);
        if ($creatorUser === null) {
            throw new \DomainException("Creator(user) not found");
        }
        $previousVersionExercise = $this->exerciseRepository->findOneBy(['id' => $createNewVersionExerciseCommand->previousVersionExerciseId]);
        if ($previousVersionExercise === null) {
            throw new \DomainException("Previous Version Exercise not found");
        }
        $firstExercise = $previousVersionExercise->getFirstExercise();
        if ($firstExercise === null) {
            $firstExercise = $previousVersionExercise;
        }
        $latestVersion = $this->getLastVersionOfExercise($firstExercise->getId());
        if ($latestVersion && $latestVersion->getId() !== $createNewVersionExerciseCommand->previousVersionExerciseId) {
            throw new \DomainException(
                "You can only create new version from the latest exercise version. " .
                "Latest version ID: " . $latestVersion->getId() .
                ". You tried to create from: " . $createNewVersionExerciseCommand->previousVersionExerciseId
            );
        }
        if ($latestVersion->getType()->value !==$createNewVersionExerciseCommand->type)
        {
            throw new \DomainException("The new version type does not match the type of previous version");
        }
        $exercise = new Exercise();
        $exercise->setName($createNewVersionExerciseCommand->name);
        $exercise->setDescription($createNewVersionExerciseCommand->description);
        if ($createNewVersionExerciseCommand->type == ExerciseType::TEST->value) {
            $exercise->setType(ExerciseType::TEST);
        } else {
            $exercise->setType(ExerciseType::TASK);
        }

        $exercise->setSkill($previousVersionExercise->getSkill());
        $exercise->setCreatorUser($creatorUser);
        $exercise->setCreatedAt(new \DateTimeImmutable());
        $exercise->setIsActive(true);
        $exercise->setPublished($createNewVersionExerciseCommand->published);
        $exercise->setFirstExercise($firstExercise);

        $maxVersion = $this->getLastExerciseVersionNumber($firstExercise->getId()) + 1;
        $exercise->setVersion($maxVersion);
        $exercise->setFirstExercise($firstExercise);

        $latestVersion->setIsActive(false);

        return $exercise;
    }

    public function getLastExerciseVersionNumber(int $firstExerciseId): ?int
    {
        $versions = $this->exerciseRepository->findVersionsNumbersByFirstExerciseId($firstExerciseId);
        if (empty($versions)) {
            throw new \DomainException("Versions ot this ex are not found. Try to create new one");
        }
        return max($versions);
    }

    public function updateExercise(Exercise $exercise, array $data): Exercise
    {
        if (isset($data['name']) && !empty(trim($data['name']))) {
            $exercise->setName($data['name']);
        }
        if (isset($data['description']) && !empty(trim($data['description']))) {
            $exercise->setDescription($data['description']);
        }
        if (isset($data['published'])) {
            $exercise->setPublished((bool) $data['published']);
        }
        $this->exerciseRepository->update($exercise);
        return $exercise;
    }


    public function deleteExercise(Exercise $exercise): void
    {
        $this->exerciseRepository->delete($exercise);
    }

    public function makeInactive(Exercise $exercise): void
    {
        $exercise->setIsActive(false);
        $exercise->setPublished(false);
        $taskQuestions = $this->taskQuestionService->getAllByExercise($exercise);
        foreach ($taskQuestions as $taskQuestion) {
            $this->taskQuestionService->makeInactive($taskQuestion);
        }
        $this->exerciseRepository->update($exercise);
    }

    public function getAllExercises(): array
    {
        return $this->exerciseRepository->findAll();
    }

    public function getExercisesWithStatusByUserAndSkillId(int $userId, int $skillId, bool $isActive): array
    {
        return $this->exerciseRepository->getExercisesWithStatusByUserAndSkillId($userId, $skillId, $isActive);
    }

    public function getOneExerciseWithStatusByUser(int $userId, bool $isActive, int $exerciseId): ?array
    {
        return $this->exerciseRepository->getOneExerciseWithStatusByUser($userId, $isActive, $exerciseId);
    }

    public function getExercisesBySkillId(int $skillId): array
    {
        $skill = $this->skillRepository->findOneBy(['id' => $skillId]);
        if ($skill === null) {
            throw new \DomainException("Skill not found");
        }
        return $this->exerciseRepository->findBy(['skill' => $skill, 'isActive' => true]);
    }


    public function getAllActiveExercises(Request $request): array
    {
        $qb = $this->exerciseRepository->createActiveExerciseQueryBuilder();

        $this->filterUtil->filter($request, $qb,[
            'type',
            'maxScore',
            'version',
        ]);

        $this->searchUtil->search($request, $qb, [
            'name',
            'description',
        ]);

        return $this->paginationUtil->paginate(
            $request,
            $qb,
        );
    }

    public function getActiveExerciseBySkillsQueryBuilder(array $skills, Request $request): array
    {
        $qb = $this->exerciseRepository->createActiveExerciseBySkillsQueryBuilder($skills);

        $this->filterUtil->filter($request, $qb,[
            'type',
            'maxScore',
            'version',
        ]);

        $this->searchUtil->search($request, $qb, [
            'name',
            'description',
        ]);

        return $this->paginationUtil->paginate(
            $request,
            $qb,
        );
    }

    public function getAllActiveExercisesWithoutPagination(): array
    {
        return $this->exerciseRepository->findBy(['isActive' => true]);
    }

    public function getExerciseById(int $exerciseId): ?Exercise
    {
        return $this->exerciseRepository->findOneBy(['id' => $exerciseId]);
    }

    public function getActiveExerciseById(int $exerciseId): ?Exercise
    {
        return $this->exerciseRepository->findOneBy(['id' => $exerciseId, 'isActive' => true]);
    }

    public function getAllVersionsOfExercise(int $exerciseId): array
    {
        $firstExercise = $this->exerciseRepository->findOneBy(['id' => $exerciseId]);
        if ($firstExercise === null) {
            throw new \DomainException('Original exercise not found');
        }
        $exerciseVersions = $this->exerciseRepository->findBy(['firstExercise' => $firstExercise]);
        $exerciseVersions[] = $firstExercise;
        return $exerciseVersions;
    }

    public function getLastVersionOfExercise(int $exerciseId): ?Exercise
    {
        return $this->exerciseRepository->findLastVersionByFirstExercise($exerciseId);
    }
}
